<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder {
    public function run() {
        $services = [
            ['title' => 'Ujenzi wa Majengo', 'description' => 'Tunajenga majengo ya kisasa kwa viwango vya kimataifa.', 'icon' => 'fa-building', 'featured' => 1, 'sort_order' => 1],
            ['title' => 'Huduma za Wafanyakazi', 'description' => 'Tunatoa wafanyakazi wenye ujuzi kwa sekta ya madini.', 'icon' => 'fa-users-gear', 'featured' => 1, 'sort_order' => 2],
            ['title' => 'Ugavi wa Jumla', 'description' => 'Ugavi wa vifaa vya ujenzi na bidhaa mbalimbali.', 'icon' => 'fa-truck', 'featured' => 1, 'sort_order' => 3],
            ['title' => 'Miundombinu', 'description' => 'Ujenzi wa barabara, madaraja na miundombinu nyingine.', 'icon' => 'fa-road', 'featured' => 0, 'sort_order' => 4],
        ];
        foreach ($services as $s) {
            Service::create([
                'title' => $s['title'],
                'slug' => Str::slug($s['title']),
                'description' => $s['description'],
                'icon' => $s['icon'],
                'featured' => $s['featured'],
                'sort_order' => $s['sort_order'],
            ]);
        }
    }
}