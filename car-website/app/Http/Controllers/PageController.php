<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class PageController extends Controller
{
    public function home()
    {
        $featuredCars = Car::take(3)->get();
        return view('home')->with('featuredCars', $featuredCars);
    }

    public function about()
    {
        return view('about');
    }

    public function inventory()
    {
        $cars = Car::all();
        return view('inventory')->with('cars', $cars);
    }

    public function services()
    {
        return view('services');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactSubmit(Request $request)
    {
        // Validate and process the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Process the contact form submission here

        return redirect()->route('contact')->with('success', 'Your message has been sent!');
    }

    public function gallery()
    {
        $cars = Car::all();
        return view('gallery')->with('cars', $cars);
    }
}
