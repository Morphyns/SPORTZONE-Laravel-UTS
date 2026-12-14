<?php

namespace App\Http\Controllers;

use App\Support\DataProduk;

class HomeController extends Controller
{
    public function index()
    {
        $produkUnggulan = collect(DataProduk::semua())->take(3)->all();

        return view('home', compact('produkUnggulan'));
    }
}
