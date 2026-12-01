<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class CarController extends Controller
{
    // Menu 1: Home
    public function home() {
        $featuredCars = Car::take(3)->get();
        return view('home', compact('featuredCars'));
    }

    // Menu 2: About Us
    public function about() {
        return view('about');
    }

    // Menu 3: Lineup Mobil (Menampilkan minimal 10 data)
    public function lineup() {
        $cars = Car::all();
        return view('lineup', compact('cars'));
    }

    // Menu 4: Contact Us
    public function contact() {
        return view('contact');
    }
}
