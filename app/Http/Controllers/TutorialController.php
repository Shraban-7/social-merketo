<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TutorialController extends Controller
{
    public function video($filename)
    {
        $json = Storage::disk('public')->get('tutorials/tutorials.json');
        $tutorials = json_decode($json, true);
        $videos = $tutorials['videos'];
        foreach($videos as $video) {
            if($video['slug'] == $filename && $video['visibility'] == true) {
                return view('tutorials.video', compact('video'));
            }
        }

        return redirect('/');
    }
}
