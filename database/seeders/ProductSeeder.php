<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Vin' => 'Selection of fine wines from around the world.',
            'Miel' => 'Pure and organic honey from local beekeepers.',
            'Jam' => 'Delicious homemade jams and preserves.',
            'Fruit' => 'Fresh and seasonal fruits.',
            'Cookie' => 'Freshly baked cookies and biscuits.',
            'Legume' => 'Organic and healthy vegetables.',
            'Huile' => 'Premium quality olive oils.'
        ];

        foreach ($categories as $name => $desc) {
            $category = \App\Models\Category::create([
                'name' => $name,
                'slug' => \Illuminate\Support\Str::slug($name),
                'description' => $desc,
            ]);

            // Add more products based on SQL dump
            if ($name === 'Vin') {
                $this->createProduct($category, 'Villa Lucia Chianti', 'Villa Lucia Chianti Vin rouge Italien millésime 2004', 200.00, 'chianti.jpeg');
                $this->createProduct($category, 'Niel Joubert', 'Vin des vignobles Joubert d\'Afrique du Sud millésime 2014 Shiraz since 1898', 400.00, 'joubert.jpeg');
                $this->createProduct($category, 'Sauvignon Blanc', 'Vin des vignobles Sauvignon en Nouvelle-Zélande Smooth & Full Bodied MARLBOROUGH - 2018', 150.00, 'sauvignon.jpeg');
                $this->createProduct($category, 'Jura Vin de paille', 'Vin de paille CÔTEST DU JURA APPELLATION D\'ORIGINE CONTROLEE 2011', 159.45, 'jura.jpeg');
                $this->createProduct($category, 'Jacob\'s Creek', 'Double Barrel Matured Shiraz 5th Vintage scotch whisky barrels', 300.60, 'jacobcreek.jpeg');
            } elseif ($name === 'Miel') {
                $this->createProduct($category, 'Miel bio naturel "Les Abeilles"', 'Miel pure des ruches Les Abeilles fabrication 100% naturelle', 35.45, 'honeybottle.jpeg');
                $this->createProduct($category, 'Miel bio traditionnel MonHoney', 'Miel pure des ruches MonHoney fabrication strictement traditionnelle', 45.00, 'tradhoney.jpeg');
                $this->createProduct($category, 'Miel bio naturel LaCroix', 'Miel pure des ruches LaCroix cultivés en plein air', 20.00, 'honey.jpg');
                $this->createProduct($category, 'Miel OnlyHoneyAndYou', 'Miel pure des ruches OnlyHoneyAndYou fabrication bio', 25.00, 'onlyhoney.jpeg');
            } elseif ($name === 'Jam') {
                $this->createProduct($category, 'Confiture de Fraise', 'Confiture de fraise 100% naturel issu de la production locale française', 10.50, 'jamfraise.jpeg');
                $this->createProduct($category, 'Confiture d\'orange', 'Confiture d\'orange 100% naturelle issu de la production locale Belge', 29.99, 'jamorange.jpeg');
            } elseif ($name === 'Fruit') {
                $this->createProduct($category, 'Fruit du dragon rouge', 'Fruit du dragon rouge 100% naturelle issu de la production locale Belge', 5.50, 'reddragonfruits.jpeg');
                $this->createProduct($category, 'Pomme rouge', 'Pomme rouge 100% naturelle issu de la production locale Belge', 5.50, 'redapplefruits.jpeg');
                $this->createProduct($category, 'Mangues Fraîches', 'Mangues issues d\'une agriculture responsable sans OGM', 2.00, 'mangoes.jpeg');
                $this->createProduct($category, 'Banane Jaune', 'Banane Jaune 100% naturelle issu de la production locale Brésilienne', 5.50, 'yellowbanana.jpeg');
            } elseif ($name === 'Cookie') {
                $this->createProduct($category, 'Biscuits aux amandes', 'Cookie aux amandes 100% naturelles de chez la boulangère', 5.00, 'cookie1.jpeg');
                $this->createProduct($category, 'Cookie fait maison', 'Cookie fait maison français au pépite de chocolat au lait', 4.00, 'cookie2.jpeg');
                $this->createProduct($category, 'Assortiment de macarons', 'Macarons au chocolat blanc et noir 100% naturels', 7.50, 'macaron.jpeg');
                $this->createProduct($category, 'Brownies au cacao', 'Brownies au cacao 100% naturels production 100% locale', 2.50, 'brownie.jpeg');
            } elseif ($name === 'Legume') {
                $this->createProduct($category, 'Poivron rouge', 'Poivron rouge issu d\'une agriculture responsable sans OGM', 1.00, 'pepper.jpeg');
                $this->createProduct($category, 'Assortiment de Brocoli', 'Brocolis issu d\'une agriculture responsable sans OGM', 10.00, 'brocoli.jpeg');
                $this->createProduct($category, 'Tomates Cerises', 'Tomates fraîches 100% naturelles sans additif chimique', 4.00, 'freshtomatoes.jpeg');
                $this->createProduct($category, 'Ail de Campagne', 'Assortiment d’ails issu d\'une agriculture responsable', 4.00, 'garlic.jpeg');
            } elseif ($name === 'Huile') {
                $this->createProduct($category, 'Huile d\'olive Extra Vierge', 'Huile d\'olive 100% naturelle produite en campagne traditionnelle', 10.50, 'oliveoil.jpeg');
            }
        }
    }

    private function createProduct($category, $name, $description, $price, $imagePath)
    {
        $product = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . rand(100, 999),
            'description' => $description,
            'price' => $price,
            'stock' => rand(10, 100),
            'is_featured' => rand(0, 1),
        ]);

        \App\Models\ProductImage::create([
            'product_id' => $product->id,
            'path' => 'images/products/' . $imagePath,
            'is_primary' => true,
        ]);
    }
}
