<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        return view('admin.applications.index');
    }

    public function show($id)
    {
        return view('admin.applications.show', compact('id'));
    }

    public function verifyPayment($id)
    {
        // verify logic
    }

    public function approve($id)
    {
        // approve logic
    }
}
