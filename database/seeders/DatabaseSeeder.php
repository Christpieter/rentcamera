<?php
namespace Database\Seeders;
use App\Models\{Equipment, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $a = new User(['name' => 'Admin', 'email' => 'admin@rental.test', 'password' => 'password']);
        $a->role = 'admin'; $a->save(); // role tidak mass-assignable → register publik aman
        foreach ([
            ['Sony A7 III', 'kamera', 3, 350000], ['Canon EOS R6', 'kamera', 2, 400000],
            ['Aputure 300D', 'lighting', 4, 150000], ['Godox SL60W', 'lighting', 5, 80000],
            ['Sigma 24-70mm f/2.8', 'lensa', 3, 120000], ['Sony 85mm f/1.8', 'lensa', 2, 100000],
            ['Manfrotto 055 Tripod', 'tripod', 6, 50000], ['C-Stand + Boom', 'grip', 8, 40000],
        ] as [$n, $c, $s, $p]) Equipment::create(['name' => $n, 'category' => $c, 'stock' => $s, 'price_per_day' => $p]);
    }
}
