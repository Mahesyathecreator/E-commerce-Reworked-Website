<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'T-Shirt Zyrex',
                'description' => 'Kaos graphic dengan desain eksklusif Zyrex',
                'price'       => 150000.00,
                'stock'       => 20,
                'size'        => 'L',
                'color'       => 'Hitam',
                'image'       => 'uploads/products/zyrex_tshirt.jpg',
                'category_id' => 1, // pastikan category id 1 ada di tabel categories
                'sku'         => 'TSHIRT001',
            ],
            [
                'name'        => 'Hoodie Jibrex',
                'description' => 'Hoodie nyaman dengan bahan fleece premium',
                'price'       => 250000.00,
                'stock'       => 15,
                'size'        => 'XL',
                'color'       => 'Abu-abu',
                'image'       => 'uploads/products/jibrex_hoodie.jpg',
                'category_id' => 2,
                'sku'         => 'HOODIE002',
            ],
            [
                'name'        => 'Topi Zyrx',
                'description' => 'Topi snapback limited edition',
                'price'       => 90000.00,
                'stock'       => 30,
                'size'        => 'All Size',
                'color'       => 'Merah',
                'image'       => 'uploads/products/zyrx_cap.jpg',
                'category_id' => 3,
                'sku'         => 'CAP003',
            ],
        ];

        // Insert batch data
        $this->db->table('products')->insertBatch($data);
    }
}
