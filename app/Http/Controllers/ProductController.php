<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Pineapple Phone 15',
                'price' => '$999',
                'description' => 'The ultimate device for creativity and connection. Features a stunning display and all-day battery life.',
                'features' => ['Titanium Design', 'A17 Pro Chip', '48MP Camera'],
                'image_key' => 'product1', // Used to map to imported image in Vue
            ],
            [
                'id' => 2,
                'name' => 'Pineapple Book Air',
                'price' => '$1199',
                'description' => 'Power and portability in perfect harmony. Supercharged by the P2 chip for blazing fast performance.',
                'features' => ['15-inch Liquid Retina', '18hr Battery', 'Silent Fanless Design'],
                'image_key' => 'product2',
            ],
            [
                'id' => 3,
                'name' => 'Pineapple Pods Pro',
                'price' => '$249',
                'description' => 'Immersive sound, like you’ve never heard. Active Noise Cancellation and personalized spatial audio.',
                'features' => ['H2 Chip', 'Adaptive Audio', 'Personalized Spatial Audio'],
                'image_key' => 'product3',
            ],
        ];

        return Inertia::render('Products/Index', [
            'products' => $products
        ]);
    }
}
