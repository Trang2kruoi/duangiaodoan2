<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return view('services.index');
    }

    public function security()
    {
        return view('services.security');
    }

    public function rental()
    {
        return view('services.rental');
    }

    public function relocation()
    {
        return view('services.relocation');
    }
}
