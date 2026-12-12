<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $apartment = PropertyType::where('slug', 'apartamento')->first();
        $house = PropertyType::where('slug', 'moradia')->first();
        $land = PropertyType::where('slug', 'terreno')->first();
        $office = PropertyType::where('slug', 'escritorio')->first();

        if (! $apartment || ! $house || ! $land || ! $office) {
            return;
        }

        $properties = [
            [
                'property_type_id' => $apartment->id,
                'title' => 'Apartamento T3 com Varanda na Polana',
                'listing_type' => 'sale',
                'status' => 'available',
                'price' => 145000.00,
                'city' => 'Maputo',
                'neighborhood' => 'Polana Cimento A',
                'address' => 'Av. Julius Nyerere, 410',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'parking_spaces' => 2,
                'area_sqm' => 145.00,
                'description' => 'Apartamento iluminado, cozinha equipada e estacionamento coberto.',
                'is_featured' => true,
            ],
            [
                'property_type_id' => $house->id,
                'title' => 'Moradia T4 com Quintal e Anexo',
                'listing_type' => 'rent',
                'status' => 'available',
                'price' => 2200.00,
                'city' => 'Matola',
                'neighborhood' => 'Belo Horizonte',
                'address' => 'Rua das Acácias, 88',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'parking_spaces' => 3,
                'area_sqm' => 280.00,
                'description' => 'Ideal para família, rua tranquila e espaço externo amplo.',
                'is_featured' => true,
            ],
            [
                'property_type_id' => $land->id,
                'title' => 'Terreno Murado de 600m² Pronto a Construir',
                'listing_type' => 'sale',
                'status' => 'available',
                'price' => 58000.00,
                'city' => 'Boane',
                'neighborhood' => 'Zona Verde',
                'address' => 'Estrada Principal, km 14',
                'bedrooms' => 0,
                'bathrooms' => 0,
                'parking_spaces' => 0,
                'area_sqm' => 600.00,
                'description' => 'Terreno plano com acesso asfaltado e documentação regularizada.',
                'is_featured' => false,
            ],
            [
                'property_type_id' => $office->id,
                'title' => 'Escritório Moderno no Centro Corporativo',
                'listing_type' => 'rent',
                'status' => 'available',
                'price' => 1650.00,
                'city' => 'Maputo',
                'neighborhood' => 'Sommerschield',
                'address' => 'Av. Kim Il Sung, 120',
                'bedrooms' => 0,
                'bathrooms' => 2,
                'parking_spaces' => 2,
                'area_sqm' => 110.00,
                'description' => 'Sala ampla, climatizada e com recepção compartilhada.',
                'is_featured' => false,
            ],
        ];

        foreach ($properties as $item) {
            $slug = Str::slug($item['title']);

            Property::firstOrCreate(
                ['slug' => $slug],
                array_merge($item, ['slug' => $slug])
            );
        }
    }
}
