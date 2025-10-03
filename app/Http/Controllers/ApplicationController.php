<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function create()
    {
        return view('application.form');
    }

    public function store(Request $request)
    {
        // ফরম সাবমিট লজিক
    }

    public function status()
    {
        return view('application.status');
    }

    public function admissionCard()
    {
        return view('application.admission-card');
    }
}
