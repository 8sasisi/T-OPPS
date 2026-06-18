<?php

namespace Database\Seeders;

use App\Models\HealthEducationContent;
use App\Models\User;
use Illuminate\Database\Seeder;

class HealthEducationContentSeeder extends Seeder
{
    public function run(): void
    {
        $creatorId = User::where('email', 'admin@topps.com')->value('id');

        $items = [
            [
                'title' => 'Understanding Hypertension',
                'category' => 'disease',
                'summary' => 'Learn the basics of high blood pressure, common symptoms, and why follow-up matters.',
                'body' => "Hypertension often has no symptoms, which is why regular screening is important.\n\nHealthy eating, exercise, and prescribed medication can help control blood pressure and reduce complications.",
            ],
            [
                'title' => 'Managing Diabetes Daily',
                'category' => 'disease',
                'summary' => 'Practical tips for medication adherence, glucose monitoring, and meal planning.',
                'body' => "Diabetes management works best when medication, diet, and movement are combined.\n\nPatients should keep their follow-up visits and report new symptoms early.",
            ],
            [
                'title' => 'Healthy Eating on a Budget',
                'category' => 'nutrition',
                'summary' => 'Affordable meal ideas that still support good nutrition for the whole family.',
                'body' => "Use local seasonal foods, include legumes, and reduce sugary drinks.\n\nA balanced plate can still be achieved without high spending.",
            ],
            [
                'title' => 'Antenatal Care Guide',
                'category' => 'maternity',
                'summary' => 'What expectant mothers should know about visits, nutrition, and danger signs.',
                'body' => "Attend antenatal clinics early and regularly.\n\nReport bleeding, severe headaches, swelling, or reduced fetal movement immediately.",
            ],
            [
                'title' => 'Daily Exercise Guide',
                'category' => 'lifestyle',
                'summary' => 'Simple movements and routines to improve strength, flexibility, and heart health.',
                'body' => "Start with walking, stretching, and gentle strength work.\n\nConsistency matters more than intensity for beginners.",
            ],
            [
                'title' => 'Malaria Prevention at Home',
                'category' => 'disease',
                'summary' => 'Use mosquito nets, remove stagnant water, and know when to seek testing.',
                'body' => "Sleeping under an insecticide-treated net remains one of the best protections.\n\nIf fever develops, test early and treat promptly.",
            ],
        ];

        foreach ($items as $item) {
            HealthEducationContent::firstOrCreate(
                ['title' => $item['title']],
                [
                    'category' => $item['category'],
                    'summary' => $item['summary'],
                    'body' => $item['body'],
                    'is_published' => true,
                    'published_at' => now(),
                    'created_by' => $creatorId,
                ]
            );
        }
    }
}
