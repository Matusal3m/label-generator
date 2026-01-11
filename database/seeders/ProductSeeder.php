<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = fopen(base_path("database/csv/products-sample.csv"), "r");

        $firstLine = true;
        while (($data = fgetcsv($csvFile, null, ";")) !== FALSE) {
            if (!$firstLine) {
                Product::create([
                    "code" => $data[0],
                    "name" => $data[1],
                    "price" => round(floatval(str_replace(',', '.', $data[2])) * 100),
                    "unit" => $data[3],
                ]);
            }
            $firstLine = false;
        }

        fclose($csvFile);
    }
}
