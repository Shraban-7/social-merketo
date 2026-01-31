<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Models\Campaign;

class DashboardController extends Controller
{
    public function index()
    {
        $widgets = Campaign::getWidgets(auth()->id());

        return view('advertiser.dashboard', compact('widgets'));
    }
}
