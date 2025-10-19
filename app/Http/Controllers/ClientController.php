<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Appointment;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:clients.manage');
    }
    public function index()
    {
        $clients = Client::withCount('appointments')->get();
        return view('clients.index', compact('clients'));
    }

    public function show(Client $client)
    {
        $appointments = $client->appointments()->with('employee')->latest()->get();
        return view('clients.show', compact('client', 'appointments'));
    }
}