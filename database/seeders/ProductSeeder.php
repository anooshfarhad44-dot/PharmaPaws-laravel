<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Pain Relief
            ['category' => 'Pain Relief', 'name' => 'ParaRelief 500mg Tablets', 'brand' => 'HealWell', 'price' => 6.99, 'compare_price' => 8.99, 'stock' => 120, 'is_featured' => true, 'dosage' => '500mg',
             'short_description' => 'Fast-acting pain and fever relief, pack of 24.',
             'description' => 'ParaRelief delivers targeted relief from mild to moderate pain and fever. Gentle on the stomach and suitable for adults and children over 12.'],

            ['category' => 'Pain Relief', 'name' => 'IbuCare Ibuprofen 200mg', 'brand' => 'HealWell', 'price' => 8.49, 'stock' => 80, 'dosage' => '200mg',
             'short_description' => 'Anti-inflammatory pain relief, 30 tablets.',
             'description' => 'Reduces inflammation, pain and fever. Ideal for headaches, muscle aches, and menstrual cramps.'],

            ['category' => 'Pain Relief', 'name' => 'Muscle Heat Patch (Pack of 5)', 'brand' => 'TheraCare', 'price' => 12.00, 'stock' => 50,
             'short_description' => 'Self-heating patches for back and neck pain.',
             'description' => 'Adhesive heat patches provide 8 hours of soothing warmth to relieve muscle tension and soreness.'],

            // Cold & Flu
            ['category' => 'Cold & Flu', 'name' => 'BreatheEase Cough Syrup 200ml', 'brand' => 'CureCo', 'price' => 9.99, 'stock' => 60, 'is_featured' => true,
             'short_description' => 'Soothing herbal cough syrup for dry and wet cough.',
             'description' => 'A gentle honey-lemon formulation that calms irritated throats and suppresses coughs through the night.'],

            ['category' => 'Cold & Flu', 'name' => 'FluShield Effervescent Tablets', 'brand' => 'CureCo', 'price' => 7.50, 'stock' => 90,
             'short_description' => 'Vitamin C + Zinc effervescent, pack of 20.',
             'description' => 'Boost your immune response during cold season with this refreshing orange-flavored effervescent.'],

            ['category' => 'Cold & Flu', 'name' => 'NasalClear Saline Spray 50ml', 'brand' => 'Breathly', 'price' => 5.99, 'stock' => 110,
             'short_description' => 'Isotonic saline nasal spray for congestion.',
             'description' => 'Non-medicated saline solution that clears blocked sinuses and moistens dry nasal passages.'],

            // Vitamins
            ['category' => 'Vitamins & Supplements', 'name' => 'DailyVit Multivitamin 60ct', 'brand' => 'VitaPure', 'price' => 14.99, 'compare_price' => 19.99, 'stock' => 200, 'is_featured' => true,
             'short_description' => 'Complete daily multivitamin for adults.',
             'description' => '23 essential vitamins and minerals in one tablet — supports energy, immunity, and everyday wellness.'],

            ['category' => 'Vitamins & Supplements', 'name' => 'Omega-3 Fish Oil 1000mg', 'brand' => 'VitaPure', 'price' => 18.99, 'stock' => 150,
             'short_description' => 'High-potency EPA & DHA softgels, 90 count.',
             'description' => 'Supports heart, brain, and joint health with purified, mercury-tested fish oil.'],

            ['category' => 'Vitamins & Supplements', 'name' => 'Vitamin D3 2000 IU', 'brand' => 'SunBoost', 'price' => 11.49, 'stock' => 180,
             'short_description' => 'Bone and immune support, 120 softgels.',
             'description' => 'Helps maintain healthy bones, teeth, and immune function year-round.'],

            // First Aid
            ['category' => 'First Aid', 'name' => 'FlexBand Fabric Bandages (50pc)', 'brand' => 'MediFirst', 'price' => 4.99, 'stock' => 300,
             'short_description' => 'Flexible fabric adhesive bandages, assorted sizes.',
             'description' => 'Breathable and stretchy bandages that stay put on elbows, knees and knuckles.'],

            ['category' => 'First Aid', 'name' => 'Antiseptic Spray 100ml', 'brand' => 'MediFirst', 'price' => 6.50, 'stock' => 90,
             'short_description' => 'Alcohol-based antiseptic for cuts and scrapes.',
             'description' => 'Cleans minor wounds and helps prevent infection. Dries quickly with no sting formula.'],

            // Allergy
            ['category' => 'Allergy Care', 'name' => 'AllerFree Non-Drowsy 30ct', 'brand' => 'ClearLife', 'price' => 13.99, 'stock' => 75,
             'short_description' => '24-hour allergy relief, loratadine 10mg.',
             'description' => 'Non-drowsy, once-daily tablet relieves sneezing, runny nose, and itchy eyes.'],

            // Dog Food
            ['category' => 'Dog Food', 'name' => 'PawPrime Adult Dry Food 5kg', 'brand' => 'PawPrime', 'price' => 34.99, 'compare_price' => 42.00, 'stock' => 60, 'is_featured' => true, 'weight' => '5 kg',
             'short_description' => 'Chicken & rice dry food for adult dogs.',
             'description' => 'Complete and balanced nutrition with real chicken, whole grains, and omega fatty acids for healthy skin and coat.'],

            ['category' => 'Dog Food', 'name' => 'PuppyGrow Starter 2kg', 'brand' => 'PawPrime', 'price' => 22.99, 'stock' => 40, 'weight' => '2 kg',
             'short_description' => 'Small-bite kibble for growing puppies.',
             'description' => 'High-protein formula enriched with DHA for brain development and calcium for strong bones.'],

            ['category' => 'Dog Food', 'name' => 'Salmon & Sweet Potato Wet Food 400g', 'brand' => 'WoofGourmet', 'price' => 3.99, 'stock' => 200, 'weight' => '400 g',
             'short_description' => 'Grain-free wet dog food, single can.',
             'description' => 'Slow-cooked salmon with sweet potato for sensitive stomachs. No artificial colors or preservatives.'],

            // Cat Food
            ['category' => 'Cat Food', 'name' => 'PurrPlus Indoor Cat 3kg', 'brand' => 'PurrPlus', 'price' => 26.99, 'stock' => 70, 'is_featured' => true, 'weight' => '3 kg',
             'short_description' => 'Hairball control formula for indoor cats.',
             'description' => 'Real chicken first ingredient, fiber blend for hairball control, and taurine for healthy eyes and heart.'],

            ['category' => 'Cat Food', 'name' => 'KittenCare Growth Formula 1kg', 'brand' => 'PurrPlus', 'price' => 14.50, 'stock' => 90, 'weight' => '1 kg',
             'short_description' => 'Complete nutrition for kittens.',
             'description' => 'High in protein and calories to fuel rapid growth during the first year.'],

            ['category' => 'Cat Food', 'name' => 'Tuna in Gravy Wet Pouches (12pk)', 'brand' => 'WhiskerDine', 'price' => 11.99, 'stock' => 120, 'weight' => '12 x 85 g',
             'short_description' => 'Variety pack of tuna wet food pouches.',
             'description' => 'Flaked tuna in a savory gravy — a complete meal that even fussy cats love.'],

            // Treats
            ['category' => 'Pet Treats', 'name' => 'Chicken Jerky Strips 200g', 'brand' => 'WoofGourmet', 'price' => 8.99, 'stock' => 150, 'weight' => '200 g',
             'short_description' => 'Slow-cooked natural chicken jerky.',
             'description' => 'Single ingredient, high-protein treats ideal for training or rewarding good behavior.'],

            ['category' => 'Pet Treats', 'name' => 'Dental Chew Sticks (Medium, 7pk)', 'brand' => 'DentaPaws', 'price' => 6.49, 'stock' => 180,
             'short_description' => 'Daily dental chews for fresh breath.',
             'description' => 'Uniquely ridged texture helps reduce plaque and tartar while your dog chews.'],

            // Small Pets
            ['category' => 'Small Pets', 'name' => 'Bunny Hay Timothy Grass 1kg', 'brand' => 'NestFarm', 'price' => 9.99, 'stock' => 80, 'weight' => '1 kg',
             'short_description' => 'Premium hand-selected timothy hay.',
             'description' => 'High-fiber hay essential for digestion and dental health of rabbits and guinea pigs.'],

            // Bird & Fish
            ['category' => 'Bird & Fish', 'name' => 'TropicFlakes Fish Food 100g', 'brand' => 'AquaLife', 'price' => 5.49, 'stock' => 130, 'weight' => '100 g',
             'short_description' => 'Color-enhancing flakes for tropical fish.',
             'description' => 'Balanced nutrition with natural color enhancers to bring out vibrant tones in tropical fish.'],
        ];

        foreach ($products as $data) {
            $category = Category::where('name', $data['category'])->first();
            if (! $category) {
                continue;
            }

            unset($data['category']);
            $data['category_id'] = $category->id;
            $data['is_active'] = true;
            $data['rating'] = round(mt_rand(40, 50) / 10, 1);
            $data['reviews_count'] = mt_rand(3, 120);
            $data['is_featured'] = $data['is_featured'] ?? false;
            $data['requires_prescription'] = $data['requires_prescription'] ?? false;

            // Attach the locally-downloaded photo if it exists (fall back to placeholder).
            $slug = Str::slug($data['name']);
            $imagePath = public_path('assets/images/products/' . $slug . '.jpg');
            if (file_exists($imagePath)) {
                $data['image'] = '/assets/images/products/' . $slug . '.jpg';
            }

            Product::updateOrCreate(['name' => $data['name']], $data);
        }
    }
}
