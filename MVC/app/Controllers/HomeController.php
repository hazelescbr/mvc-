<?php

namespace App\Controllers;

use App\Models\Model;

class HomeController
{
    public function index()
    {
        $model = new Model();
        return view('home');
    }

    public function show($slug)
    {
        echo "Mostrando el contenido del curso: " . $slug;
    }
}