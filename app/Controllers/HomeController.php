<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $this->view('home/index', ['title' => 'Selamat Datang di HafalanKu']);
    }
}
