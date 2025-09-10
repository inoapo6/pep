<?php

namespace Database\Seeders;

use App\Models\AgentOption;
use Illuminate\Database\Seeder;

class AgentOptionSeeder extends Seeder
{
    public function run(): void
    {
        $options = [
            [
                'name'=>'Initial Screening Call',
                'slug'=>'initial-screening-call',
                'color'=>'circle-pink'
            ],
            [
                'name'=>'Interview for Open Position',
                'slug'=>'interview-for-open-position',
                'color'=>'circle-green'
            ],
            [
                'name'=>"Career Consultation",
                'slug'=>'career-consultation',
                'color'=>'circle-cyan'
            ],
            [
                'name'=>"Follow-Up & Next Steps",
                'slug'=>'follow-up-next-steps',
                'color'=>'circle-purple'
            ]
        ];
        AgentOption::truncate();
        //if not exists, create but only check with slug
        foreach ($options as $option) {
            \App\Models\AgentOption::firstOrCreate(
                ['slug' => $option['slug']],
                ['name' => $option['name'], 'color' => $option['color']]
            );
        }

    }
}
