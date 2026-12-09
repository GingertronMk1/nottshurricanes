<?php

namespace Database\Seeders;

use App\Models\Fixture;
use Illuminate\Database\Seeder;

class FixtureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['touch', 'union'];

        $seedFixtures = function (string $type): void {
            Fixture::factory(50)->forRugbyType($type)->create();
        };

        if ($this->command === null) {
            foreach ($types as $type) {
                $seedFixtures($type);
            }

            return;
        }

        $this->command->withProgressBar($types, $seedFixtures);
        $this->command->newLine();
    }
}
