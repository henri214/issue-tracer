<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tags = Tag::factory(10)->create();

        Project::factory(5)
            ->create()
            ->each(function ($project) use ($tags) {

                Issue::factory(rand(3, 8))
                    ->create([
                        'project_id' => $project->id,
                    ])
                    ->each(function ($issue) use ($tags) {

                        // attach tags
                        $issue->tags()->attach(
                            $tags->random(rand(1, 3))->pluck('id')->toArray()
                        );

                        // comments MUST include author_name if factory doesn't guarantee it
                        Comment::factory(rand(2, 6))->create([
                            'issue_id' => $issue->id,
                        ]);
                    });
            });
    }
}
