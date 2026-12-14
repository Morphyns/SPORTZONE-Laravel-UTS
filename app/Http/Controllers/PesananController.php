<?php

namespace App\Http\Controllers;

use App\Support\DataProduk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function create()
    {
        $daftarProduk = DataProduk::tersedia();

        return view('pesanan.create', compact('daftarProduk'));
    }

    public function store(Request $request)
    {
        $namaProdukTersedia = array_column(DataProduk::tersedia(), 'nama');

        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:50'],
            'email' => ['required', 'email', 'max:100'],
            'telepon' => ['required', 'digits_between:10,13'],
            'produk' => ['required', Rule::in($namaProdukTersedia)],
            'jumlah' => ['required', 'integer', 'min:1', 'max:20'],
            'alamat' => ['required', 'string', 'min:10', 'max:300'],
            'metode_bayar' => ['required', Rule::in(['Transfer Bank', 'COD', 'E-Wallet'])],
            'catatan' => ['nullable', 'string', 'max:200'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.min' => 'Nama minimal :min karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.digits_between' => 'Nomor telepon harus 10 sampai 13 digit.',
            'produk.required' => 'Silakan pilih produk.',
            'produk.in' => 'Produk tidak tersedia atau pilihan tidak valid.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'jumlah.max' => 'Maksimal :max barang per pesanan.',
            'alamat.min' => 'Alamat minimal :min karakter.',
            'metode_bayar.required' => 'Pilih metode pembayaran.',
        ]);

        // Simulasi pemesanan sesuai modul: data divalidasi dan flash message ditampilkan.
        // Belum disimpan ke database.
        return redirect()->route('pesanan.create')->with(
            'success',
            "Terima kasih, {$validated['nama']}! Pesanan {$validated['jumlah']} {$validated['produk']} berhasil dicatat sebagai simulasi."
        );
    }
}
