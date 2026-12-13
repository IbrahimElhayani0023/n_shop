<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nshop.test'],
            [
                'name' => 'Administrateur N Shop',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
            ]
        );

        User::updateOrCreate(
            ['email' => 'client@nshop.test'],
            [
                'name' => 'Client Démo',
                'password' => Hash::make('password'),
                'role' => UserRole::Client,
            ]
        );

        $categories = [
            ['name' => 'Épicerie fine', 'description' => 'Produits gourmands pour sublimer vos moments du quotidien.'],
            ['name' => 'Maison & déco', 'description' => 'Des essentiels élégants pour une maison chaleureuse.'],
            ['name' => 'Beauté naturelle', 'description' => 'Soins doux et naturels pour prendre soin de vous.'],
            ['name' => 'Accessoires', 'description' => 'Des accessoires pratiques et stylés pour tous les jours.'],
            ['name' => 'Atelier local', 'description' => 'Sélection artisanale fabriquée en petites séries.'],
        ];

        $categoryModels = collect($categories)->mapWithKeys(function (array $data): array {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                ]
            );

            return [$data['name'] => $category];
        });

        $products = [
            ['category' => 'Épicerie fine', 'name' => 'Miel de lavande artisanal', 'description' => 'Un miel français parfumé, récolté en Provence, idéal pour le thé ou les tartines.', 'price' => 9.90, 'stock' => 25],
            ['category' => 'Épicerie fine', 'name' => 'Confiture de figues maison', 'description' => 'Confiture généreuse en fruits, parfaite avec du fromage ou du pain frais.', 'price' => 7.50, 'stock' => 18],
            ['category' => 'Épicerie fine', 'name' => "Huile d'olive vierge extra", 'description' => 'Huile douce et fruitée, pressée à froid pour accompagner vos salades.', 'price' => 14.90, 'stock' => 30],
            ['category' => 'Maison & déco', 'name' => 'Bougie parfumée coton', 'description' => 'Bougie artisanale à la cire végétale, parfum propre et réconfortant.', 'price' => 19.90, 'stock' => 15],
            ['category' => 'Maison & déco', 'name' => 'Mug en grès émaillé', 'description' => 'Mug robuste au style naturel, parfait pour le café du matin.', 'price' => 12.00, 'stock' => 40],
            ['category' => 'Maison & déco', 'name' => 'Plaid doux en coton', 'description' => 'Plaid léger et confortable pour canapé ou chambre.', 'price' => 34.90, 'stock' => 12],
            ['category' => 'Beauté naturelle', 'name' => 'Savon de Marseille pur', 'description' => 'Savon traditionnel, doux pour la peau et adapté à un usage quotidien.', 'price' => 5.90, 'stock' => 50],
            ['category' => 'Beauté naturelle', 'name' => 'Crème mains karité', 'description' => 'Crème nourrissante au karité pour des mains douces toute la journée.', 'price' => 11.50, 'stock' => 22],
            ['category' => 'Accessoires', 'name' => 'Tote bag en toile', 'description' => 'Sac réutilisable en toile épaisse, pratique pour les courses et le quotidien.', 'price' => 16.00, 'stock' => 35],
            ['category' => 'Accessoires', 'name' => 'Gourde isotherme 500 ml', 'description' => 'Gourde élégante qui garde vos boissons fraîches ou chaudes pendant des heures.', 'price' => 24.90, 'stock' => 20],
            ['category' => 'Atelier local', 'name' => 'Carnet relié à la main', 'description' => 'Carnet de notes artisanal avec papier épais, idéal pour l’écriture.', 'price' => 13.90, 'stock' => 16],
            ['category' => 'Atelier local', 'name' => 'Planche à découper en hêtre', 'description' => 'Planche en bois naturel, fabriquée localement, durable et élégante.', 'price' => 29.90, 'stock' => 10],
        ];

        foreach ($products as $data) {
            $category = $categoryModels[$data['category']];

            Product::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'image_path' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
