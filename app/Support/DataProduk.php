<?php

namespace App\Support;

class DataProduk
{
    public static function semua(): array
    {
        return [
            ['id'=>1, 'nama'=>'Sepatu Running AeroFlex', 'harga'=>450000, 'kategori'=>'Sepatu', 'stok'=>12, 'tersedia'=>true, 'deskripsi'=>'Sepatu lari ringan dengan bantalan empuk untuk latihan harian.', 'ikon'=>'👟'],
            ['id'=>2, 'nama'=>'Bola Sepak ProMatch', 'harga'=>185000, 'kategori'=>'Bola', 'stok'=>8, 'tersedia'=>true, 'deskripsi'=>'Bola sepak untuk latihan dan pertandingan bersama teman.', 'ikon'=>'⚽'],
            ['id'=>3, 'nama'=>'Jersey SportZone Home', 'harga'=>125000, 'kategori'=>'Pakaian', 'stok'=>20, 'tersedia'=>true, 'deskripsi'=>'Jersey olahraga berbahan ringan dan nyaman menyerap keringat.', 'ikon'=>'👕'],
            ['id'=>4, 'nama'=>'Raket Badminton Power', 'harga'=>275000, 'kategori'=>'Raket', 'stok'=>0, 'tersedia'=>false, 'deskripsi'=>'Raket badminton seimbang untuk permainan menyerang dan bertahan.', 'ikon'=>'🏸'],
            ['id'=>5, 'nama'=>'Bola Basket Street', 'harga'=>210000, 'kategori'=>'Bola', 'stok'=>6, 'tersedia'=>true, 'deskripsi'=>'Bola basket dengan grip nyaman untuk bermain di lapangan.', 'ikon'=>'🏀'],
            ['id'=>6, 'nama'=>'Dumbbell 5 KG', 'harga'=>160000, 'kategori'=>'Fitness', 'stok'=>10, 'tersedia'=>true, 'deskripsi'=>'Dumbbell untuk latihan kekuatan di rumah maupun gym.', 'ikon'=>'🏋️'],
        ];
    }

    public static function cari(int $id): ?array
    {
        return collect(self::semua())->firstWhere('id', $id);
    }

    public static function tersedia(): array
    {
        return array_values(array_filter(self::semua(), fn ($produk) => $produk['tersedia']));
    }
}
