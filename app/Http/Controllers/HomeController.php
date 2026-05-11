<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function motos()
    {
        $motos = Motorcycle::all();
        return view('motos', compact('motos'));
    }

    public function rent()
    {
        $motos = Motorcycle::all();
        return view('rent', compact('motos'));
    }

    public function contact()
    {
        return view('contact');
    }
}
