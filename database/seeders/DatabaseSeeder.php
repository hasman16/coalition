<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Task::query()->delete();
        Project::query()->delete();

        $projectTaskMap = [
            'Website Redesign' => [
                'Collect current UI feedback',
                'Prepare wireframes',
                'Review homepage copy',
            ],
            'Immigrant Support Campaign' => [
                'Draft outreach email templates',
                'Schedule community Q&A session',
                'Publish social media teaser post',
            ],
            'Operations Improvements' => [
                'Audit onboarding checklist',
                'Update team documentation',
                'Set up monthly metrics dashboard',
            ],
        ];

        foreach ($projectTaskMap as $projectName => $tasks) {
            $project = Project::query()->create([
                'name' => $projectName,
            ]);

            foreach ($tasks as $index => $taskName) {
                Task::query()->create([
                    'project_id' => $project->id,
                    'name' => $taskName,
                    'priority' => $index + 1,
                ]);
            }
        }
    }
}
