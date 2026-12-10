<?php

namespace Database\Seeders;

use App\Enums\PageContentSlot;
use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (PageContentSlot::cases() as $slot) {
            PageContent::query()->firstOrCreate(
                ['slot' => $slot->value],
                ['content' => $slot->defaultContent()],
            );
        }
    }
}
