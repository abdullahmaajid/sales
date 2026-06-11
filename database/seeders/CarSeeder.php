<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;
use App\Models\CarVariant;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $cars = [
            [
                'name' => 'New Ayla',
                'category' => 'Hatchback',
                'description' => 'City car hemat bahan bakar dengan desain sporty dan fitur modern untuk mobilitas harian Anda.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => '1.0 M MT', 'price' => 161900000, 'transmission' => 'MT'],
                    ['name' => '1.0 X MT', 'price' => 174800000, 'transmission' => 'MT'],
                    ['name' => '1.0 X CVT', 'price' => 194800000, 'transmission' => 'CVT'],
                    ['name' => '1.2 R MT', 'price' => 186900000, 'transmission' => 'MT'],
                    ['name' => '1.2 R CVT', 'price' => 206900000, 'transmission' => 'CVT'],
                ]
            ],
            [
                'name' => 'New Sigra',
                'category' => 'MPV',
                'description' => 'Mobil keluarga 7 penumpang dengan kabin lega dan harga paling terjangkau di kelasnya.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => '1.0 D MT MC', 'price' => 166650000, 'transmission' => 'MT'],
                    ['name' => '1.2 X MT MC', 'price' => 183100000, 'transmission' => 'MT'],
                    ['name' => '1.2 R AT MC', 'price' => 204900000, 'transmission' => 'AT'],
                    ['name' => '1.2 R MT MC', 'price' => 194500000, 'transmission' => 'MT'],
                ]
            ],
            [
                'name' => 'Rocky',
                'category' => 'SUV',
                'description' => 'Compact SUV tangguh bertenaga turbo dengan fitur keselamatan ASA dan desain sporty.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => '1.2 M MT', 'price' => 238100000, 'transmission' => 'MT'],
                    ['name' => '1.2 X CVT', 'price' => 270100000, 'transmission' => 'CVT'],
                    ['name' => '1.0 R TC CVT ASA', 'price' => 299600000, 'transmission' => 'CVT'],
                ]
            ],
            [
                'name' => 'New Terios',
                'category' => 'SUV',
                'description' => 'SUV legendaris Daihatsu yang tangguh untuk petualangan keluarga di segala medan.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => 'X MT MC', 'price' => 281750000, 'transmission' => 'MT'],
                    ['name' => 'X AT MC', 'price' => 291750000, 'transmission' => 'AT'],
                    ['name' => 'R MT CUSTOM MC', 'price' => 321650000, 'transmission' => 'MT'],
                    ['name' => 'R AT CUSTOM MC', 'price' => 341650000, 'transmission' => 'AT'],
                ]
            ],
            [
                'name' => 'All New Xenia',
                'category' => 'MPV',
                'description' => 'MPV keluarga premium dengan desain eksterior baru yang lebih atraktif dan kabin luas.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => '1.3 M MT', 'price' => 252750000, 'transmission' => 'MT'],
                    ['name' => '1.5 R MT', 'price' => 286450000, 'transmission' => 'MT'],
                    ['name' => '1.5 R CVT ASA', 'price' => 306450000, 'transmission' => 'CVT'],
                ]
            ],
            [
                'name' => 'New Sirion',
                'category' => 'Hatchback',
                'description' => 'Hatchback stylish dengan fitur lengkap dan handling terbaik di kelasnya.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => 'AT', 'price' => 253450000, 'transmission' => 'AT'],
                    ['name' => 'AT Premium', 'price' => 265450000, 'transmission' => 'AT'],
                ]
            ],
            [
                'name' => 'Luxio',
                'category' => 'MPV',
                'description' => 'MPV tangguh dengan kabin super lega untuk bisnis maupun keluarga besar.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => 'D MT', 'price' => 251150000, 'transmission' => 'MT'],
                    ['name' => 'X MT', 'price' => 268650000, 'transmission' => 'MT'],
                    ['name' => 'X AT', 'price' => 281150000, 'transmission' => 'AT'],
                ]
            ],
            [
                'name' => 'Gran Max Pick Up',
                'category' => 'Commercial',
                'description' => 'Kendaraan niaga andalan dengan daya angkut besar dan irit bahan bakar.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => '1.3 STD', 'price' => 188150000, 'transmission' => 'MT'],
                    ['name' => '1.5 STD', 'price' => 196150000, 'transmission' => 'MT'],
                    ['name' => '1.5 AC PS', 'price' => 210150000, 'transmission' => 'MT'],
                ]
            ],
            [
                'name' => 'Gran Max Minibus',
                'category' => 'Commercial',
                'description' => 'Minibus serbaguna kapasitas besar untuk kebutuhan bisnis travel dan angkutan.',
                'image_url' =>  'https://picsum.photos/seed/' . uniqid() . '/600/400',
                'variants' => [
                    ['name' => '1.3 D FH', 'price' => 194150000, 'transmission' => 'MT'],
                    ['name' => '1.5 D PS', 'price' => 219650000, 'transmission' => 'MT'],
                ]
            ],
        ];

        foreach ($cars as $carData) {
            $variants = $carData['variants'];
            unset($carData['variants']);

            $car = Car::create($carData);

            foreach ($variants as $variant) {
                $car->variants()->create($variant);
            }
        }
    }
}
