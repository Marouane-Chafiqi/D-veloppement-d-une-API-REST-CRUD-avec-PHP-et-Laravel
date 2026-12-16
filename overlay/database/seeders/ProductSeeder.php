<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $info = Category::where('name', 'Informatique')->value('id');
        $acc  = Category::where('name', 'Accessoires')->value('id');
        $tel  = Category::where('name', 'Téléphonie')->value('id');

        $products = [
            ['Ordinateur portable Lenovo', 'Intel Core i7, 16 Go RAM, SSD 512 Go', 8500.00, 10, $info],
            ['Ordinateur portable HP', 'Intel Core i5, 8 Go RAM, SSD 256 Go', 6200.00, 14, $info],
            ['Écran Dell 24 pouces', 'Full HD, IPS, HDMI', 1650.00, 25, $info],
            ['Imprimante Canon', 'Jet d\'encre multifonction', 1190.00, 8, $info],
            ['Clavier mécanique', 'Switch rouge, rétroéclairé', 450.00, 40, $acc],
            ['Souris sans fil Logitech', 'Bluetooth, 2400 DPI', 199.90, 60, $acc],
            ['Casque audio Sony', 'Réduction de bruit active', 1490.00, 18, $acc],
            ['Webcam HD', '1080p avec microphone', 320.00, 35, $acc],
            ['Hub USB-C', '7 ports, HDMI 4K', 280.00, 50, $acc],
            ['Smartphone Samsung Galaxy', '128 Go, 6 Go RAM', 3900.00, 22, $tel],
            ['Smartphone Xiaomi Redmi', '128 Go, 8 Go RAM', 2300.00, 30, $tel],
            ['Chargeur rapide 65W', 'USB-C, GaN', 249.00, 70, $tel],
            ['Coque de protection', 'Silicone, plusieurs modèles', 59.00, 120, $tel],
            ['Disque SSD externe 1 To', 'USB 3.2, 1050 Mo/s', 1100.00, 16, $info],
            ['Routeur Wi-Fi 6', 'Double bande AX3000', 890.00, 12, $info],
        ];

        foreach ($products as [$name, $description, $price, $quantity, $categoryId]) {
            Product::firstOrCreate(
                ['name' => $name],
                [
                    'description' => $description,
                    'price'       => $price,
                    'quantity'    => $quantity,
                    'category_id' => $categoryId,
                ]
            );
        }
    }
}
