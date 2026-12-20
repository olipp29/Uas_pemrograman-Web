<?php

namespace Database\Seeders;

use App\Models\CafeTable;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CafeSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kasir@cafepos.test'],
            [
                'name' => 'Kasir CafePOS',
                'password' => Hash::make('password'),
            ]
        );

        $tables = [
            ['nomor_meja' => 'M-01', 'kapasitas' => 2, 'status' => 'available'],
            ['nomor_meja' => 'M-02', 'kapasitas' => 4, 'status' => 'available'],
            ['nomor_meja' => 'M-03', 'kapasitas' => 4, 'status' => 'available'],
            ['nomor_meja' => 'M-04', 'kapasitas' => 6, 'status' => 'available'],
            ['nomor_meja' => 'M-05', 'kapasitas' => 2, 'status' => 'available'],
        ];

        foreach ($tables as $table) {
            CafeTable::updateOrCreate(
                ['nomor_meja' => $table['nomor_meja']],
                $table
            );
        }

        $menus = [
            ['nama_menu' => 'Kopi Susu Gula Aren', 'kategori' => 'Kopi', 'harga' => 22000, 'stok' => 50],
            ['nama_menu' => 'Americano', 'kategori' => 'Kopi', 'harga' => 18000, 'stok' => 40],
            ['nama_menu' => 'Matcha Latte', 'kategori' => 'Non-Kopi', 'harga' => 26000, 'stok' => 30],
            ['nama_menu' => 'Croissant Butter', 'kategori' => 'Pastry', 'harga' => 20000, 'stok' => 25],
            ['nama_menu' => 'Rice Bowl Ayam', 'kategori' => 'Makanan', 'harga' => 32000, 'stok' => 20],
        ];

        foreach ($menus as $menu) {
            Menu::firstOrCreate(
                ['nama_menu' => $menu['nama_menu']],
                $menu
            );
        }
    }
}