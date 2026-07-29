<?php

use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Routing\Route;

Route::get('/debug-seed-tmp-x9f3', function () {
    if (request('secret') !== env('SEEDER_SECRET')) {
        abort(403);
    }

    $log = [];

    $log[] = "1. Empezando...";

    $user = User::firstOrCreate(
        ['email' => 'cliente@stylecut.com'],
        [
            'name' => 'Cliente VIP',
            'password' => bcrypt('123456'),
            'email_verified_at' => now(),
        ]
    );
    $log[] = "2. Usuario creado: " . $user->id;

    Product::create([
        'name' => 'Cera Mate Premium Test',
        'description' => 'Test',
        'price' => 15.99,
        'stock' => 50,
        'image_url' => 'https://example.com/test.jpg'
    ]);
    $log[] = "3. Producto creado";

    Service::create([
        'name' => 'Corte Test',
        'description' => 'Test',
        'price' => 20.00,
        'duration_minutes' => 30,
        'is_active' => true
    ]);
    $log[] = "4. Servicio creado";

    $log[] = "5. TODO TERMINADO";

    return response()->json($log);
});