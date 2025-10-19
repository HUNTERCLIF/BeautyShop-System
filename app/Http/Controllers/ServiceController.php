<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:services.manage');
    }
    public function index()
    {
        $services = Service::with('products')->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $products = Product::active()->get();
        return view('services.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'products' => 'nullable|array',
            'quantities' => 'nullable|array'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
            $validated['image'] = basename($imagePath);
        }

        $service = Service::create($validated);

        // Attach products with quantities
        if ($request->has('products')) {
            $productsData = [];
            foreach ($request->products as $index => $productId) {
                $quantity = $request->quantities[$index] ?? 1;
                $productsData[$productId] = ['quantity_used' => $quantity];
            }
            $service->products()->sync($productsData);
        }

        return redirect()->route('services.index')->with('success', 'Service created successfully!');
    }

    public function edit(Service $service)
    {
        $service->load('products');
        $products = Product::active()->get();
        return view('services.edit', compact('service', 'products'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'products' => 'nullable|array',
            'quantities' => 'nullable|array'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($service->image) {
                Storage::disk('public')->delete('services/' . $service->image);
            }
            
            $imagePath = $request->file('image')->store('services', 'public');
            $validated['image'] = basename($imagePath);
        }

        $service->update($validated);

        // Sync products with quantities
        if ($request->has('products')) {
            $productsData = [];
            foreach ($request->products as $index => $productId) {
                $quantity = $request->quantities[$index] ?? 1;
                $productsData[$productId] = ['quantity_used' => $quantity];
            }
            $service->products()->sync($productsData);
        } else {
            $service->products()->detach();
        }

        return redirect()->route('services.index')->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        // Delete associated image
        if ($service->image) {
            Storage::disk('public')->delete('services/' . $service->image);
        }

        $service->update(['is_active' => false]);
        return redirect()->route('services.index')->with('success', 'Service deactivated successfully!');
    }

    public function show(Service $service)
    {
        $service->load('products');
        return view('services.show', compact('service'));
    }
}