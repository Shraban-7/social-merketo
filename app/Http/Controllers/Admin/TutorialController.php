<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TutorialController extends Controller
{
    public function index()
    {
        $json = Storage::disk('public')->get('tutorials/tutorials.json');
        $tutorials = json_decode($json, true);

        return view('admin.tutorials', compact('tutorials'));
    }
}
