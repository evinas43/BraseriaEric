<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            'Entrants' => [
                ['name' => 'Pa amb tomàquet', 'description' => 'Pa de pagès torrat amb tomàquet, oli i sal.', 'price' => 3.50, 'allergens' => 'Gluten.'],
                ['name' => 'Croquetes de rostit', 'description' => 'Sis croquetes casolanes.', 'price' => 8.00, 'allergens' => 'Gluten, ou, llet.'],
                ['name' => 'Pebrots del Padró', 'description' => 'Pebrots fregits amb sal en escates.', 'price' => 6.50, 'allergens' => 'Vegana. Sense al·lèrgens principals.'],
            ],
            'Amanides' => [
                ['name' => 'Amanida de ventresca', 'description' => 'Tomàquet de temporada, ventresca i ceba tendra.', 'price' => 11.00, 'allergens' => 'Peix.'],
                ['name' => 'Amanida de formatge de cabra', 'description' => 'Enciams, formatge de cabra gratinat, nous i mel.', 'price' => 10.50, 'allergens' => 'Vegetariana. Llet, fruits de closca.'],
            ],
            'Carns a la brasa' => [
                ['name' => 'Entrecot de vedella', 'description' => '300 g amb patates i escalivada.', 'price' => 22.00, 'allergens' => 'Sense al·lèrgens principals.'],
                ['name' => 'Botifarra amb mongetes', 'description' => 'Botifarra de pagès amb mongetes del ganxet.', 'price' => 13.50, 'allergens' => 'Pot contenir sulfits.'],
                ['name' => 'Costelles de xai', 'description' => 'Amb allioli de la casa.', 'price' => 19.00, 'allergens' => 'Ou.'],
            ],
            'Peix' => [
                ['name' => 'Llobarro a la brasa', 'description' => 'Llobarro sencer amb verdures.', 'price' => 21.00, 'allergens' => 'Peix.'],
                ['name' => 'Calamars a la planxa', 'description' => 'Amb all i julivert.', 'price' => 15.50, 'allergens' => 'Mol·luscs.'],
            ],
            'Postres' => [
                ['name' => 'Crema catalana', 'description' => 'Cremada al moment.', 'price' => 5.50, 'allergens' => 'Llet, ou.'],
                ['name' => 'Pastís de formatge', 'description' => 'Amb melmelada de gerds.', 'price' => 6.00, 'allergens' => 'Llet, ou, gluten.'],
            ],
            'Begudes' => [
                ['name' => 'Aigua mineral', 'description' => 'Ampolla de 50 cl.', 'price' => 2.00, 'allergens' => null],
                ['name' => 'Vi negre de la casa', 'description' => 'Copa. DO Empordà.', 'price' => 3.50, 'allergens' => 'Sulfits.'],
            ],
        ];

        $position = 1;

        foreach ($menu as $categoryName => $dishes) {
            $category = Category::create([
                'name' => $categoryName,
                'position' => $position++,
            ]);

            foreach ($dishes as $dish) {
                $category->dishes()->create($dish);
            }
        }
    }
}
