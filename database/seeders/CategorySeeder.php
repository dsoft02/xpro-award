<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'MOST IMPROVED XPRO - 2025',
                'description' => 'The "MOST IMPROVED XPRO" refers to someone who has shown significant growth, progress, or development in his football for the year.',
                'icon' => '📈',
            ],
            [
                'name' => 'MOST INNOVATIVE XPRO - 2025',
                'description' => '"MOST INNOVATIVE XPRO" refers to someone exceptionally creative, original, and forward-thinking. This individual is skilled at introducing new ideas, methods, or approaches and often finds unique solutions to problems.',
                'icon' => '💡',
            ],
            [
                'name' => 'MOST PERSONABLE XPRO - 2025',
                'description' => 'The "MOST PERSONABLE XPRO" refers to someone enjoyable, charming, and easy to interact with.',
                'icon' => '🤝',
            ],
            [
                'name' => 'BEST FUN/LIVELY XPRO - 2025',
                'description' => 'A "FUN/LIVELY PERSON" refers to someone who is both enjoyable to be around (fun) and has an endearing, kind, or charming personality (lovely). They combine a sense of humor or playfulness.',
                'icon' => '🎉',
            ],
            [
                'name' => 'BEST NEW XPRO - 2025',
                'description' => '"BEST NEW MEMBER" refers to a newcomer in XPRO FC who has made an outstanding impression or significant contributions during their initial period.',
                'icon' => '⭐',
            ],
            [
                'name' => 'MOST SUPPORTIVE XPRO - 2025',
                'description' => '"MOST SUPPORTIVE MEMBER" refers to someone in XPRO FC who consistently offers help, encouragement, and assistance to others.',
                'icon' => '💪',
            ],
            [
                'name' => 'MOST PUNCTUAL XPRO - 2025',
                'description' => '"MOST PUNCTUAL" refers to someone who consistently arrives on time or completes tasks within the expected deadlines.',
                'icon' => '⏰',
            ],
            [
                'name' => 'BEST DEFENDER XPRO - 2025',
                'description' => 'The "BEST DEFENDER" refers to a player who excels at preventing the opposing team from scoring or creating goal-scoring opportunities. This player is skilled in various defensive techniques such as intercepting passes, tackling, blocking shots, marking opponents, and positioning themselves effectively.',
                'icon' => '🛡️',
            ],
            [
                'name' => 'BEST MIDFIELDER XPRO - 2025',
                'description' => '"BEST MIDFIELDER" refers to a player who excels in controlling and influencing the game from the middle of the pitch. He is crucial for linking defense and attack, distributing passes, creating goal-scoring opportunities, and maintaining possession.',
                'icon' => '🎯',
            ],
            [
                'name' => 'BEST ATTACKER XPRO - 2025',
                'description' => 'The "BEST ATTACKER" refers to a player who excels at scoring goals and creating offensive opportunities for their team. This player is highly skilled in finishing, dribbling, and positioning themselves in dangerous areas to exploit the opposition\'s defense.',
                'icon' => '⚽',
            ],
            [
                'name' => 'BEST GOALKEEPER XPRO - 2025',
                'description' => 'The "BEST GOALKEEPER" refers to a player who excels at protecting the goal and preventing the opposing team from scoring. He demonstrates exceptional reflexes, shot-stopping ability, command of the penalty area, and decision-making under pressure.',
                'icon' => '🧤',
            ],
            [
                'name' => 'BEST BEHAVED XPRO - 2025',
                'description' => 'A "BEST-BEHAVED PERSON" refers to someone who consistently demonstrates exemplary manners, self-control, and respect for others.',
                'icon' => '👔',
            ],
            [
                'name' => 'MAN-OF-THE-YEAR AWARD - 2025',
                'description' => '"MAN OF THE YEAR" refers to an individual who has had a significant and positive impact during a particular year. This recognition is awarded to someone who has made remarkable achievements, contributed greatly to specific issues, or shown leadership, innovation, or extraordinary efforts that have positively affected others in XPRO FC in general.',
                'icon' => '🏆',
            ],
            [
                'name' => 'BEST LONG DISTANCE XPRO - 2025',
                'description' => 'The term "BEST DISTANCE MEMBER" typically refers to XPRO member who is recognized for his exceptional involvement or consistent participation despite coming from a long distance every week.',
                'icon' => '🚗',
            ],
            [
                'name' => 'BEST DIASPORA XPRO - 2025',
                'description' => '"BEST DIASPORA MEMBER" refers to an individual in XPRO who is living outside their homeland but has made notable contributions or achieved significant success. This person is recognized for their positive impact, support, or involvement with XPRO FC while residing in a foreign place.',
                'icon' => '🌍',
            ],
            [
                'name' => 'ENGAGEMENT CHAMPION XPRO - 2025',
                'description' => 'The term "ENGAGEMENT CHAMPION" typically refers to an XPRO member who is KNOWN for his CONSISTENT involvement or consistent participation AND VARIOUS discussions/arguments on THE XPRO GENERAL PLATFORM IN THE YEAR.',
                'icon' => '💬',
            ],
            [
                'name' => 'BEST PLAYER XPRO - 2025',
                'description' => 'The "BEST PLAYER" refers to a player who HAS DONE VERY WELL AND consistently throughout the YEAR 2025.',
                'icon' => '🥇',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
