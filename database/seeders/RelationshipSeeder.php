<?php

namespace Database\Seeders;

use App\Models\Relationship;
use Illuminate\Database\Seeder;

class RelationshipSeeder extends Seeder
{
    public function run(): void
    {
        $items = ['Spouse', 'Child', 'Parent', 'Sibling', 'Other'];
        foreach ($items as $desc) {
            Relationship::firstOrCreate(
                ['description' => $desc],
                ['status' => 'active']
            );
        }
    }
}
