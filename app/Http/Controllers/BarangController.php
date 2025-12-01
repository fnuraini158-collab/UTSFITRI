<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Barang2Controller extends Controller
{
   public function index()
   {
    $data = barang2::all();
    return view ('index', ["data"=> $data]);
   }
}
