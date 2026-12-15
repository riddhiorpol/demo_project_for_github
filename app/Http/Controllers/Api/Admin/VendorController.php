<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index() {
        return response()->json([
            'success'=> 'true',
            'vendors'=> Vendor::all()
        ]);
    }
}
