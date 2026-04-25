<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Medicine
            ['name' => 'Pain Relief', 'type' => 'medicine', 'icon' => 'pill', 'description' => 'Over-the-counter pain relievers and anti-inflammatory medicines.'],
            ['name' => 'Cold & Flu', 'type' => 'medicine', 'icon' => 'thermometer', 'description' => 'Cough syrups, decongestants, and fever reducers.'],
            ['name' => 'Vitamins & Supplements', 'type' => 'medicine', 'icon' => 'leaf', 'description' => 'Multivitamins, minerals and nutritional support.'],
            ['name' => 'First Aid', 'type' => 'medicine', 'icon' => 'bandage', 'description' => 'Bandages, antiseptics and wound care.'],
            ['name' => 'Allergy Care', 'type' => 'medicine', 'icon' => 'flower', 'description' => 'Antihistamines and allergy relief products.'],

            // Pet Food
            ['name' => 'Dog Food', 'type' => 'pet_food', 'icon' => 'dog', 'description' => 'Dry food, wet food and treats for dogs of all ages.'],
            ['name' => 'Cat Food', 'type' => 'pet_food', 'icon' => 'cat', 'description' => 'Premium nutrition for kittens and adult cats.'],
            ['name' => 'Pet Treats', 'type' => 'pet_food', 'icon' => 'bone', 'description' => 'Healthy treats and chews for dogs and cats.'],
            ['name' => 'Small Pets', 'type' => 'pet_food', 'icon' => 'rabbit', 'description' => 'Food for rabbits, hamsters and guinea pigs.'],
            ['name' => 'Bird & Fish', 'type' => 'pet_food', 'icon' => 'bird', 'description' => 'Bird seed mixes and fish flakes.'],
        ];

        foreach ($categories as $i => $data) {
            Category::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['is_active' => true, 'sort_order' => $i])
            );
        }
    }
}
