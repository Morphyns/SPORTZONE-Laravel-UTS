<?php

namespace App\Http\Controllers;

use App\Support\DataProduk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $daftarProduk = DataProduk::semua();
        $kategori = $request->query('kategori');

        if ($kategori) {
            $daftarProduk = array_values(array_filter(
                $daftarProduk,
                fn ($produk) => $produk['kategori'] === $kategori
            ));
        }

        return view('produk.index', compact('daftarProduk', 'kategori'));
    }

    public function show(int $id)
    {
        $produk = DataProduk::cari($id);
        abort_if(! $produk, 404);

        return view('produk.show', compact('produk'));
    }
}
