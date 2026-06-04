<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the admin user we created in DatabaseSeeder
        $user = User::where('email', 'admin@example.com')->first();

        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Example Project 1: A Lo-Fi Hip Hop track
        Project::create([
            'user_id' => $user->id,
            'title' => 'Late Night Coding Vibes',
            'status' => Project::STATUS_DRAFT,
            'genre' => 'Lo-Fi Hip Hop',
            'mood' => 'Chill, Focused, Relaxing',
            'duration_seconds' => 180,
            'bpm' => 85,
            'instruments' => ['Piano', 'Vinyl Crackle', 'Muted Bass', 'Drum Machine'],
            'use_case' => 'Background music for a programming tutorial video',
            'creative_brief' => 'A relaxed, mid-tempo lo-fi hip hop track with a melancholic piano melody, a deep muted bassline, and classic vinyl crackle effects. Suitable for deep work or studying.',
        ]);

        // Example Project 2: An Epic Cinematic track
        Project::create([
            'user_id' => $user->id,
            'title' => 'The Final Battle',
            'status' => Project::STATUS_BRIEF_READY,
            'genre' => 'Cinematic Orchestral',
            'mood' => 'Epic, Tense, Triumphant',
            'duration_seconds' => 120,
            'bpm' => 120,
            'instruments' => ['Strings', 'Brass', 'Timpani', 'Choir'],
            'use_case' => 'Intro sequence for a gaming montage',
            'creative_brief' => 'A fast-paced and dramatic orchestral piece. It starts slow with tense strings, building up quickly to a massive brass and choir crescendo, ending on a triumphant note.',
        ]);

        // Example Project 3: Upbeat Synthwave
        Project::create([
            'user_id' => $user->id,
            'title' => 'Neon Nights',
            'status' => Project::STATUS_DRAFT,
            'genre' => 'Synthwave / Retrowave',
            'mood' => 'Upbeat, Nostalgic, Energetic',
            'duration_seconds' => 210,
            'bpm' => 110,
            'instruments' => ['Analog Synthesizers', 'Drum Machine', 'Electric Bass'],
            'use_case' => 'Background music for a tech review vlog',
            'creative_brief' => 'An upbeat, 80s-inspired synthwave track with a driving bassline, bright neon synth leads, and a punchy snare. It should feel energetic but not overwhelming.',
        ]);
    }
}
