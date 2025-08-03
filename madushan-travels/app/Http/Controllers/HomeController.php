<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\BusRoute;

class HomeController extends Controller
{
    public function index()
    {
        // Get some featured vehicles for the home page
        $featuredVehicles = Vehicle::available()
            ->take(4)
            ->get();

        // Get active bus routes count
        $busRoutesCount = BusRoute::active()->count();

        return view('home.index', compact('featuredVehicles', 'busRoutesCount'));
    }
}
