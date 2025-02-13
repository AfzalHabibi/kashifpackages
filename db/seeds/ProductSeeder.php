<?php
declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class ProductSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [];

        // for ($i = 1; $i <= 100; $i++) {
        //     $data[] = [
        //         'product_name' => 'Product ' . $i,
        //         'sale_price' => rand(50, 500), // Random price between 50 and 500
        //         'purchase_price' => rand(50, 500), // Random price between 50 and 500
        //         'quantity' => rand(10, 100), // Random stock between 10 and 100
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s'),
        //         'created_by'=>1,
        //         'sale_able'=>1,
                
        //     ];
        // }

        // // Insert data into the 'products' table
        // $this->table('products')->insert($data)->save();
    }
}
