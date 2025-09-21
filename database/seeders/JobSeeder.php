<?php

namespace Plugins\JobBoard\Database\Seeders;

use Illuminate\Database\Seeder;
use Plugins\JobBoard\Models\JobBoard;

class JobSeeder extends Seeder
{
    public function run()
    {
        JobBoard::create([
            'title' => 'Web Developer',
            'description' => 'Responsible for frontend/backend web development.',
            'status' => 'open',
        ]);

        JobBoard::create([
            'title' => 'Graphic Designer',
            'description' => 'Create social media and website designs.',
            'status' => 'closed',
        ]);
    }
}
