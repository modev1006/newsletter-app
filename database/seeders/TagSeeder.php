<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'Clients', 'color' => '#10b981'],
            ['name' => 'Prospects', 'color' => '#f59e0b'],
            ['name' => 'VIP', 'color' => '#8b5cf6'],
            ['name' => 'Newsletter Hebdo', 'color' => '#3b82f6'],
            ['name' => 'Nouveautés', 'color' => '#ef4444'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(['name' => $tag['name']], $tag);
        }
    }
}
