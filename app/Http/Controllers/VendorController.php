<?php

namespace App\Http\Controllers;

use App\Http\Requests\VenderRequest;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendors = Vendor::all();
        return view('admin.vendors', compact('vendors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VenderRequest $request)
    {
        $vendor = $request->validated();
        $vendor['user_id'] = auth()->id();
        $store = Vendor::create($vendor);
        if ($store) {
            return redirect()->route('dashboard')->with('success', 'Vendor created successfully');
        }

        return redirect()->back()->with('error', 'Unable to create vendor. Please try again.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vendor $vendor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vendor $vendor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vendor $vendor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vendor $vendor)
    {
        //
    }
}
