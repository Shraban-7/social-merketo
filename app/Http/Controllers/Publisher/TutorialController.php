<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TutorialController extends Controller
{
    public function index()
    {
        $json = Storage::disk('public')->get('tutorials/meta_app.json');
        
        $tutorials = json_decode($json, true); 

        return view('publisher.tutorials', compact('tutorials'));
    }
}
