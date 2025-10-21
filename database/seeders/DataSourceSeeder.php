<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DataSource;

class DataSourceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'NewsAPI', 'slug' => 'newsapi'],
            ['name' => 'The Guardian', 'slug' => 'guardian'],
            ['name' => 'The New York Times', 'slug' => 'nytimes'],
        ];

        foreach ($rows as $row) {
            DataSource::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
