<?php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
      $deskripsi = "Selamat datang di halaman home kami!";
      return view('welcome2', compact('deskripsi')); 
    
    }
}