<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $jsonPath = public_path('articles.json');
        
        if (!file_exists($jsonPath)) {
            return view('pages.home', ['articles' => []]);
        }

        $jsonContent = file_get_contents($jsonPath);
        $articles = json_decode($jsonContent, true);

        if (!is_array($articles)) {
            $articles = [];
        }

        return view('pages.home', ['articles' => $articles]);
    }
}