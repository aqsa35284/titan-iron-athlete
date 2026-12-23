<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\JourneyEntry;
use App\Models\LifestylePost;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $journey = [
            [
                'year' => '2016',
                'title' => 'The Garage Iron Foundation',
                'subtitle' => 'Before stage lights, there was a cold concrete floor and a rusted barbell.',
                'body' => 'Every morning began at 4:45 AM with compound lifts, handwritten training logs, and strict meal prep. Learning biomechanics and progressive overload from scratch built the structural density that still defines my physique today.',
                'milestone_metric' => '182 lbs -> 212 lbs Off-Season',
                'image_path' => 'journey/origin-2016.webp',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'year' => '2018',
                'title' => 'First National Heavyweight Stage',
                'subtitle' => 'Stepping under pro-grade lighting and discovering peak week discipline.',
                'body' => 'Sixteen weeks of zero-cheat prep taught me how physiology responds to precision hydration, sodium balance, and posing stamina. Walking off stage with a top-three national placement cemented my decision to go all-in.',
                'milestone_metric' => '5.4% Stage Body Fat',
                'image_path' => 'journey/first-stage-2018.webp',
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'year' => '2021',
                'title' => 'Earning the IFBB Pro Card',
                'subtitle' => 'Overall Heavyweight Champion & turning professional.',
                'body' => 'After three years of targeted lagging-part specialization on upper chest and hamstring sweep, everything clicked on finals night. Earning my Pro Card proved that relentless consistency beats genetics alone.',
                'milestone_metric' => 'Overall Pro Qualifier Winner',
                'image_path' => 'journey/pro-card-2021.webp',
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'year' => '2024',
                'title' => 'World Stage Conditioning Block',
                'subtitle' => 'Refining classic symmetry with modern mass.',
                'body' => 'Collaborating with sports scientists, physical therapists, and posing coaches elevated my presentation into a complete athletic package. Every rep, sleep cycle, and recovery protocol became measurable.',
                'milestone_metric' => '244 lbs Stage Weight',
                'image_path' => 'journey/olympia-prep-2024.webp',
                'sort_order' => 4,
                'is_published' => true,
            ],
            [
                'year' => '2026',
                'title' => 'The Titan Iron Standard',
                'subtitle' => 'Sharing battle-tested training gear and performance essentials.',
                'body' => 'Titan Iron exists to equip dedicated lifters with apparel and training hardware built for real gym abuse—no gimmicks, no fragile stitching, only championship-grade standards.',
                'milestone_metric' => '10+ Years Competitive Prep',
                'image_path' => 'journey/legacy-2026.webp',
                'sort_order' => 5,
                'is_published' => true,
            ],
        ];

        foreach ($journey as $entry) {
            JourneyEntry::updateOrCreate(
                ['year' => $entry['year'], 'title' => $entry['title']],
                $entry
            );
        }

        $achievements = [
            [
                'title' => 'Titan Pro Classic Champion',
                'event_name' => 'IFBB Titan Pro Invitational',
                'year' => 2025,
                'placement' => '1st Place Overall',
                'category' => 'Classic & Open Heavyweight',
                'description' => 'Unanimous first-place scorecard across prejudging and finals, recognized for crisp abdominal vacuum control and posterior chain density.',
                'evidence_note' => 'Official Scorecard #TPC-2025-01',
                'image_path' => 'achievements/pro-title.webp',
                'is_verified' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Iron City Pro Gold Medalist',
                'event_name' => 'Iron City Pro Showdown',
                'year' => 2024,
                'placement' => '1st Place',
                'category' => 'Men’s Pro Bodybuilding',
                'description' => 'Secured direct qualification for the World Finals with peak conditioning and balanced V-taper proportions.',
                'evidence_note' => 'Official Judges Ledger #ICP-2024-88',
                'image_path' => 'achievements/classic-champ.webp',
                'is_verified' => true,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Best Posing & Symmetry Award',
                'event_name' => 'Atlantic Coast Pro',
                'year' => 2023,
                'placement' => 'Special Jury Honor',
                'category' => 'Presentation & Conditioning',
                'description' => 'Awarded for classic transition flow, stage command, and striated conditioning during the 60-second evening routine.',
                'evidence_note' => 'Verified Event Citation #ACP-2023',
                'image_path' => 'achievements/iron-record.webp',
                'is_verified' => true,
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'National Pro Qualifier Overall',
                'event_name' => 'NPC / National Championships',
                'year' => 2021,
                'placement' => '1st Place Heavyweight & Overall',
                'category' => 'Pro Card Qualifier',
                'description' => 'Defeated 42 class winners to earn official professional league status.',
                'evidence_note' => 'Pro Card License #IFBB-PRO-4419',
                'image_path' => 'achievements/athlete-year.webp',
                'is_verified' => true,
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'title' => '685 lb Raw Deadlift Gym PR',
                'event_name' => 'Venice Strength Combine',
                'year' => 2024,
                'placement' => 'Verified Exhibition Lift',
                'category' => 'Strength Milestone',
                'description' => 'Pulled raw with figure-8 straps during peak off-season strength phase at 258 lbs bodyweight.',
                'evidence_note' => 'Judged Exhibition Video Log',
                'image_path' => 'achievements/iron-record.webp',
                'is_verified' => true,
                'is_published' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Athlete of the Year Nominee',
                'event_name' => 'Pro Physique Guild Awards',
                'year' => 2025,
                'placement' => 'Top 3 Finalist',
                'category' => 'Brand & Sportsmanship',
                'description' => 'Recognized for natural athlete mentorship, transparent prep education, and fan community outreach.',
                'evidence_note' => 'Guild Ballot Archive #2025',
                'image_path' => 'achievements/athlete-year.webp',
                'is_verified' => true,
                'is_published' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($achievements as $item) {
            Achievement::updateOrCreate(
                ['title' => $item['title'], 'year' => $item['year']],
                $item
            );
        }

        $lifestyle = [
            [
                'title' => 'Mechanical Tension: My 5-Day Hypertrophy Split',
                'slug' => 'mechanical-tension-5-day-hypertrophy-split',
                'pillar' => 'training',
                'excerpt' => 'How controlled eccentrics, full-range stretch, and 6–10 rep working sets build dense stage muscle without wrecking joints.',
                'body' => "Every session revolves around two heavy compound movements executed with surgical tempo, followed by isolated cable and machine work taken strictly to technical failure.\n\nInstead of chasing ego weights, I track progressive rep quality across 12-week mesocycles: 3-second eccentrics, a hard pause in the lengthened position, and explosive concentric drive.",
                'read_time_minutes' => 5,
                'image_path' => 'lifestyle/training.webp',
                'video_url' => null,
                'published_at' => now()->subDays(14),
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => '6-Meal Precision Nutrition & Carb Cycling Blueprint',
                'slug' => 'precision-nutrition-carb-cycling-blueprint',
                'pillar' => 'nutrition',
                'excerpt' => 'Structuring protein timing, peri-workout carbohydrates, and micronutrients to fuel heavy sessions while staying lean.',
                'body' => "Nutrition is 70% of the visual outcome on stage. My daily intake stays anchored around 1.2g of high-bioavailability protein per pound of lean mass, paired with clean complex carbs timed around training.\n\nHigh-output leg and back days receive extra jasmine rice and fruit post-workout, while rest days taper starch to sharpen insulin sensitivity.",
                'read_time_minutes' => 6,
                'image_path' => 'lifestyle/nutrition.webp',
                'video_url' => null,
                'published_at' => now()->subDays(10),
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Recovery Protocol: Sleep Architecture & CNS Reset',
                'slug' => 'recovery-protocol-sleep-cns-reset',
                'pillar' => 'recovery',
                'excerpt' => 'You do not grow in the gym—you grow during deep recovery. My non-negotiable evening routine for joint and nervous system repair.',
                'body' => "Training intensely five days a week demands disciplined recovery. I treat 8 hours of dark, cool sleep with the same priority as heavy squats.\n\nTwo weekly contrast therapy sessions, daily thoracic mobility drills, and scheduled deload weeks every seventh week keep connective tissue resilient year-round.",
                'read_time_minutes' => 4,
                'image_path' => 'lifestyle/recovery.webp',
                'video_url' => null,
                'published_at' => now()->subDays(6),
                'is_published' => true,
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'title' => 'Peak Week Behind the Scenes: 72 Hours to Stage',
                'slug' => 'peak-week-behind-the-scenes',
                'pillar' => 'behind_the_scenes',
                'excerpt' => 'Inside the final studio posing rounds, carb-load check-ins, and calm mental focus before stepping under the spotlights.',
                'body' => "Peak week is never about drastic last-minute tricks—it is about executing a calm, repeatable plan when conditioning is already dialed in weeks early.\n\nBetween posing practice under overhead lights and quiet recovery walks, the goal is stepping onto the stage full, dry, and composed.",
                'read_time_minutes' => 5,
                'image_path' => 'lifestyle/behind-the-scenes.webp',
                'video_url' => null,
                'published_at' => now()->subDays(2),
                'is_published' => true,
                'is_featured' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($lifestyle as $post) {
            LifestylePost::updateOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }
    }
}
