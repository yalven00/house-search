<?php

namespace Database\Seeders;

use App\Models\House;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HousesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Путь к CSV файлу
        $csvFile = database_path('seeders/data/property-data.csv');

        // Открываем файл
        $file = fopen($csvFile, 'r');

        // Пропускаем заголовок (если есть)
        fgetcsv($file);

        // Читаем данные
        while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
            House::create([
                'name' => $data[0],
                'price' => $data[1],
                'bedrooms' => $data[2],
                'bathrooms' => $data[3],
                'storeys' => $data[4],
                'garages' => $data[5],
            ]);
        }

        fclose($file);
    }
}