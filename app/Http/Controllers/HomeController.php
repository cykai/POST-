<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller 
{
    public function index()
    {
        $allCategories = ['Ako pa', 'ba', 'dawg?'];

        return view ('home', ['categories'=> $allCategories]);
    }
}