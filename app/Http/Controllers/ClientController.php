<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class ClientController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
    public static function middleware(): array
    {
        return [
            new middleware('permission:create clients', only: ['create']),
            new middleware('permission:view clients', only: ['index']),
            new middleware('permission:delete clients', only: ['destroy']),
            new middleware('permission:edit clients', only: ['edit']),
        ];
    }
    public function index(Request $request)
    {
        $query = Client::query();

        if (!empty($request->input('client_name'))) {
            $search = $request->input('client_name');
            $query->where('client_name', 'like', "%$search%");
        }

        if (!empty($request->input('email'))) {
            $search = $request->input('email');
            $query->where('email', 'like', "%$search%");
        }

        $clients = $query->orderBy('client_name')->paginate(10);
        // $localtime = now()->setTimezone($clients->timezone)->format('Y-m-d H:i:s');
        return view('clients.list', compact(
            'clients',
            //  'localtime'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validations = Validator::make($request->all(), [
            'client_name' => 'bail|required|min:3|max:20',
            'email' => 'bail|required|email|unique:clients,email',
            'phone_no' => 'bail|nullable|max:20', // Optional
            'whatsapp' => 'bail|nullable|max:20', // Optional
            'city' => 'bail|nullable|string|max:12',
            'country' => 'bail|required',
            'timezone' => 'bail|required',
            'industry' => 'bail|nullable|max:20',
            'status' => 'bail|required',
            'gender' => 'bail|nullable|in:Male,Female',
        ]);

        if ($validations->fails()) {
            return to_route('clients.create')->withInput()->withErrors($validations);
        }

        $clients = Client::create([
            'client_name' => $request->client_name,
            'email' => $request->email,
            'phone_no' => $request->phone_no,
            'whatsapp' => $request->whatsapp,
            'gender' => $request->gender,
            'designation' => $request->designation,
            'industry' => $request->industry,
            'city' => $request->city,
            'country' => $request->country,
            'timezone' => $request->timezone,
            'status' => $request->status,
        ]);

        if ($clients) {
            return to_route('clients.index')->with('success', 'Client created successfully');
        }

        return to_route('clients.create')->withInput()->with('error', 'Failed to create client');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $client = Client::findOrFail($id);

        if (!$client) {
            return to_route('clients.index')->with('error', 'Sorry client not found');
        }

        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $client = Client::findOrFail($id); // Step 1: Find the existing client

        $validations = Validator::make($request->all(), [
            'client_name' => 'bail|required|min:3|max:20',
            'email' => 'bail|required|email|unique:clients,email,' . $client->id,
            'phone_no' => 'bail|nullable|max:20',
            'whatsapp' => 'bail|nullable|max:20',
            'city' => 'bail|nullable|string|max:12',
            'country' => 'bail|required',
            'timezone' => 'bail|required|timezone',
            'industry' => 'bail|nullable|max:20',
            'status' => 'bail|required',
            'gender' => 'bail|nullable|in:Male,Female',
        ]);

        if ($validations->fails()) {
            return redirect()->back()->withInput()->withErrors($validations);
        }

        // Step 2: Update the existing client
        $client->update([
            'client_name' => $request->client_name,
            'email' => $request->email,
            'phone_no' => $request->phone_no,
            'whatsapp' => $request->whatsapp,
            'gender' => $request->gender,
            'designation' => $request->designation,
            'industry' => $request->industry,
            'city' => $request->city,
            'country' => $request->country,
            'timezone' => $request->timezone,
            'status' => $request->status,
        ]);

        return to_route('clients.index')->with('success', 'Client updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'status' => false,
                'error' => 'Sorry, client not found',
            ]);
        }

        if ($client->delete()) {
            return response()->json([
                'status' => true,
                'success' => 'Client Deleted Successfully',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'error' => 'Sorry, client not deleted',
            ], 500);
        }
    }
}