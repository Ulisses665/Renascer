<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Dish;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::where('email', 'sulisses665@gmail.com')->update(['role' => 'admin']);
        User::where('email', 'ulissestest1@gmail.com')->update(['role' => 'user']);

        $dishes = [
            ['name' => 'Spaghetti alla Carbonara', 'origin' => '🇮🇹 Itália · Roma', 'description' => 'Massa envolvida em ovos, pecorino romano, guanciale e pimenta-do-reino.', 'price' => 34.90, 'image' => '/images/carbonara.jpg'],
            ['name' => 'Pizza Margherita', 'origin' => '🇮🇹 Itália · Nápoles', 'description' => 'Massa artesanal, molho de tomate, mozzarella fresca e manjericão.', 'price' => 32.90, 'image' => '/images/pizza-margherita.jpg'],
            ['name' => 'Gyoza', 'origin' => '🇯🇵 Japão · Tóquio', 'description' => 'Pastéis dourados recheados com carne suína, repolho e gengibre.', 'price' => 22.90, 'image' => '/images/gyoza.jpg'],
            ['name' => 'Tacos al Pastor', 'origin' => '🇲🇽 México · Puebla', 'description' => 'Tortilhas de milho com carne marinada, abacaxi, cebola e coentro.', 'price' => 27.90, 'image' => '/images/tacos.jpg'],
            ['name' => 'Pão de Queijo', 'origin' => '🇧🇷 Brasil · Minas Gerais', 'description' => 'Porção de pãezinhos quentinhos, feitos com queijo artesanal mineiro.', 'price' => 12.90, 'image' => '/images/pao-de-queijo.jpg'],
            ['name' => 'Butter Chicken', 'origin' => '🇮🇳 Índia · Nova Délhi', 'description' => 'Frango macio em molho cremoso de tomate e especiarias, com arroz basmati.', 'price' => 34.90, 'image' => '/images/butter-chicken.jpg'],
        ];

        foreach ($dishes as $dish) {
            Dish::firstOrCreate(['name' => $dish['name']], $dish);
        }
    }
}
