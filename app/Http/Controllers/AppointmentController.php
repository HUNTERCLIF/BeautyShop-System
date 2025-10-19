<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Service;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Twilio\Rest\Client as TwilioClient;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['client', 'employee', 'payments'])
            ->latest()
            ->paginate(10);
        
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $services = Service::with('products')->where('is_active', true)->get();
        $employees = Employee::where('is_active', true)->get();
        
        return view('appointments.create', compact('services', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_phone' => 'required|string',
            'client_name' => 'required|string',
            'services' => 'required|array',
            'employee_id' => 'required|exists:employees,id'
        ]);

        DB::transaction(function () use ($validated) {
            // Find or create client
            $client = Client::firstOrCreate(
                ['phone' => $validated['client_phone']],
                ['name' => $validated['client_name']]
            );

            // Calculate total and check product availability
            $services = Service::with('products')->whereIn('id', $validated['services'])->get();
            $total = $services->sum('price');

            // Check if all products are available in sufficient quantities
            $insufficientProducts = $this->checkProductAvailability($services);
            
            if (!empty($insufficientProducts)) {
                throw new \Exception("Insufficient stock for: " . implode(', ', $insufficientProducts));
            }

            // Create appointment
            $appointment = Appointment::create([
                'receipt_number' => Appointment::generateReceiptNumber(),
                'client_id' => $client->id,
                'employee_id' => $validated['employee_id'],
                'total_amount' => $total,
                'services' => $services->toArray(),
                'status' => 'pending'
            ]);

            // Attach services to appointment (many-to-many relationship)
            $appointment->servicesList()->attach($validated['services']);

            // Send SMS with receipt
            //$this->sendReceiptSMS($client->phone, $appointment);
        });

        return redirect()->route('appointments.index')->with('success', 'Appointment created successfully! Receipt sent via SMS.');
    }

    /**
     * Check if all products required for services are available in sufficient quantities
     */
    private function checkProductAvailability($services)
    {
        $insufficientProducts = [];

        foreach ($services as $service) {
            foreach ($service->products as $product) {
                $quantityUsed = $product->pivot->quantity_used;
                if (!$product->hasSufficientStock($quantityUsed)) {
                    $insufficientProducts[] = "{$product->name} (Need: {$quantityUsed}, Available: {$product->quantity})";
                }
            }
        }

        return $insufficientProducts;
    }

    /**
     * Deduct product quantities when appointment is completed
     */
    public function completeAppointment(Appointment $appointment)
    {
        DB::transaction(function () use ($appointment) {
            // Check product availability again before completing
            $serviceIds = $appointment->servicesList->pluck('id')->toArray();
            $services = Service::with('products')->whereIn('id', $serviceIds)->get();
            
            $insufficientProducts = $this->checkProductAvailability($services);
            
            if (!empty($insufficientProducts)) {
                throw new \Exception("Cannot complete appointment. Insufficient stock for: " . implode(', ', $insufficientProducts));
            }

            // Deduct product quantities
            $this->deductProductQuantities($appointment);

            // Mark appointment as completed
            $appointment->update(['status' => 'completed']);

            // Send completion SMS
            //$this->sendCompletionSMS($appointment->client->phone, $appointment);
        });

        return redirect()->back()->with('success', 'Appointment completed successfully! Product quantities deducted.');
    }

    /**
     * Deduct product quantities for all services in the appointment
     */
    private function deductProductQuantities(Appointment $appointment)
    {
        $deductionLog = [];

        // Load services with their products
        $services = $appointment->servicesList()->with('products')->get();
        
        foreach ($services as $service) {
            foreach ($service->products as $product) {
                $quantityUsed = $product->pivot->quantity_used;
                
                if ($product->hasSufficientStock($quantityUsed)) {
                    $oldQuantity = $product->quantity;
                    $product->deductQuantity($quantityUsed);
                    $newQuantity = $product->quantity;
                    
                    $deductionLog[] = [
                        'product' => $product->name,
                        'quantity_used' => $quantityUsed,
                        'old_stock' => $oldQuantity,
                        'new_stock' => $newQuantity
                    ];
                } else {
                    throw new \Exception("Insufficient stock for {$product->name}. Required: {$quantityUsed}, Available: {$product->quantity}");
                }
            }
        }

        // Log the deductions for audit
        \Log::info("Product deductions for appointment {$appointment->receipt_number}", $deductionLog);
    }

    private function sendReceiptSMS($phone, $appointment)
    {
        try {
            $formattedPhone = $this->formatPhoneNumber($phone);
            
           

            $servicesList = '';
            foreach ($appointment->formatted_services as $service) {
                $servicesList .= "• {$service->name} - KES " . number_format($service->price, 2) . "\n";
            }

            $message = "🌟 Beauty Shop Appointment Confirmation 🌟\n\n";
            $message .= "Dear {$appointment->client->name},\n\n";
            $message .= "Your appointment has been confirmed!\n\n";
            $message .= "📋 Receipt Number: {$appointment->receipt_number}\n";
            $message .= "👤 Attendant: {$appointment->employee->name}\n\n";
            $message .= "Services Booked:\n{$servicesList}\n";
            $message .= "💰 Total Amount: KES " . number_format($appointment->total_amount, 2) . "\n\n";
            $message .= "Please present this receipt number when making payment.\n";
            $message .= "Thank you for choosing Beauty Shop! 💅";

            $twilio->messages->create(
                $formattedPhone,
                [
                    'from' => env('TWILIO_PHONE_NUMBER', '+1234567890'),
                    'body' => $message
                ]
            );

            \Log::info("SMS sent successfully to {$formattedPhone} for appointment {$appointment->receipt_number}");

        } catch (\Exception $e) {
            \Log::error("SMS sending failed: " . $e->getMessage());
        }
    }

    private function sendCompletionSMS($phone, $appointment)
    {
        try {
            $formattedPhone = $this->formatPhoneNumber($phone);
            
            

            $message = "✅ Beauty Shop Service Completed ✅\n\n";
            $message .= "Dear {$appointment->client->name},\n\n";
            $message .= "Your beauty services have been completed successfully!\n\n";
            $message .= "📋 Receipt Number: {$appointment->receipt_number}\n";
            $message .= "💰 Amount Paid: KES " . number_format($appointment->total_amount, 2) . "\n\n";
            $message .= "We hope you enjoyed your experience! 💖\n\n";
            $message .= "Please share your feedback: " . url("/feedback/{$appointment->id}");
            $message .= "\n\nThank you for choosing Beauty Shop!";

            $twilio->messages->create(
                $formattedPhone,
                [
                    'from' => env('TWILIO_PHONE_NUMBER', '+1234567890'),
                    'body' => $message
                ]
            );

            \Log::info("Completion SMS sent to {$formattedPhone} for appointment {$appointment->receipt_number}");

        } catch (\Exception $e) {
            \Log::error("Completion SMS sending failed: " . $e->getMessage());
        }
    }

    private function formatPhoneNumber($phone)
    {
        $phone = preg_replace('/\D/', '', $phone);
        
        if (substr($phone, 0, 1) === '0') {
            $phone = '254' . substr($phone, 1);
        }
        
        if (substr($phone, 0, 1) !== '+') {
            $phone = '+' . $phone;
        }
        
        return $phone;
    }

    public function getByReceipt($receiptNumber)
    {
        $appointment = Appointment::with(['client', 'servicesList.products'])
            ->where('receipt_number', $receiptNumber)
            ->first();

        if ($appointment) {
            return response()->json([
                'success' => true,
                'appointment' => $appointment,
                'products_used' => $this->getProductsUsedInAppointment($appointment)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Appointment not found'
        ]);
    }

    /**
     * Get all products used in an appointment with quantities
     */
    private function getProductsUsedInAppointment(Appointment $appointment)
    {
        $productsUsed = [];

        // Load services with their products
        $services = $appointment->servicesList()->with('products')->get();
        
        foreach ($services as $service) {
            foreach ($service->products as $product) {
                $quantityUsed = $product->pivot->quantity_used;
                
                if (isset($productsUsed[$product->id])) {
                    $productsUsed[$product->id]['quantity'] += $quantityUsed;
                } else {
                    $productsUsed[$product->id] = [
                        'name' => $product->name,
                        'quantity' => $quantityUsed,
                        'current_stock' => $product->quantity,
                        'has_sufficient_stock' => $product->hasSufficientStock($quantityUsed)
                    ];
                }
            }
        }

        return array_values($productsUsed);
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['client', 'employee', 'payments', 'servicesList.products']);
        
        // Get products used in this appointment
        $productsUsed = $this->getProductsUsedInAppointment($appointment);
        
        return view('appointments.show', compact('appointment', 'productsUsed'));
    }

    public function destroy(Appointment $appointment)
    {
        if ($appointment->status === 'completed') {
            return redirect()->back()->with('error', 'Cannot delete completed appointment.');
        }

        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully.');
    }

    public function resendSMS(Appointment $appointment)
    {
        try {
            $this->sendReceiptSMS($appointment->client->phone, $appointment);
            
            return response()->json([
                'success' => true,
                'message' => 'SMS receipt resent successfully!'
            ]);
        } catch (\Exception $e) {
            \Log::error("Resend SMS failed: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to resend SMS: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check stock availability for services before creating appointment
     */
    public function checkStock(Request $request)
    {
        $serviceIds = $request->input('services', []);
        $services = Service::with('products')->whereIn('id', $serviceIds)->get();
        
        $insufficientProducts = $this->checkProductAvailability($services);
        
        return response()->json([
            'has_sufficient_stock' => empty($insufficientProducts),
            'insufficient_products' => $insufficientProducts,
            'message' => empty($insufficientProducts) 
                ? 'All products are available in sufficient quantities' 
                : 'Some products have insufficient stock'
        ]);
    }
}