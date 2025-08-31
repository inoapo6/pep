<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AgentOptionSeeder extends Seeder
{
    public function run(): void
    {
        $options = [
            [
                'name'=>'JazzHR Follow Up',
                'slug'=>'jazzhr-follow-up',
                'color'=>'circle-pink'
            ],
            [
                'name'=>'Help with JazzHR',
                'slug'=>'help-with-jazzhr',
                'color'=>'circle-green'
            ],
            [
                'name'=>"Let's have a quick chat",
                'slug'=>'let-s-have-a-quick-chat',
                'color'=>'circle-cyan'
            ],
            [
                'name'=>"JazzHR Demo",
                'slug'=>'jazzhr-demo',
                'color'=>'circle-purple'
            ]
        ];
        //if not exists, create but only check with slug
        foreach ($options as $option) {
            \App\Models\AgentOption::firstOrCreate(
                ['slug' => $option['slug']],
                ['name' => $option['name'], 'color' => $option['color']]
            );
        }

    }
}
