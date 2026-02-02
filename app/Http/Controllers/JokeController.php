<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class JokeController extends Controller
{
    
    public static function index(){

        $response = Http::get("https://official-joke-api.appspot.com/jokes/programming/ten/");

        $joke = json_decode($response->body());
        $random_joke = collect($joke)->random(3);
        
        echo json_encode($random_joke);
        die();
    }

}
