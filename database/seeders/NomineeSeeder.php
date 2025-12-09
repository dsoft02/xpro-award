<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nominee;
use App\Models\Category;

class NomineeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nominees for each category
        $defenderNominees = [
            'DR. DAUDU', 'OLABODE', 'NNAEMEKA', 'OCHAI', 'AKINDELE', 'IZU', 'BENSON', 'BERNARD',
            'PST. DAVE', 'LEKE', 'SEGXY', 'KACHI', 'AMBOLIC', 'WAHAB', 'STAN', 'KAYODE', 'OSEWE',
            'ANAYO', 'TAIWO', 'MONTANA', 'YINKA', 'MARTINI', 'FISHY', 'PROMISE', 'MUSTY', 'PST. LEO',
            'BARRY', 'BENJAMIN', 'LEKAN', 'JOHNSON', 'IFEANYI', 'FEMI', 'JEGEDO', 'SHOLLAY', 'ARIYO',
            'STEVE', 'ABODE', 'LAZYBONE', 'WALE', 'JAY', 'ABBEY', 'SOLOMON'
        ];

        $forwardNominees = [
            'DAMI', 'BOLU', 'DR. IZU', 'SEYE', 'EUGENE', 'TOSIN', 'SHAGGI', 'KINGSLEY', 'PLAN', 'VALUBA',
            'FAYEMZ', 'ROSCO', 'OLAWALE', 'KADUTH', 'MOMOFO', 'TOTI', 'JUWON', 'CALEB', 'NIKKY', 'FG',
            'GERMAN', 'EYITAYO'
        ];

        $midfieldNominees = [
            'COLLINS', 'CASTRO', 'AFEEZ', 'AFOLABI', 'YEMI', 'MILLAR', 'EMUYI', 'DAYO', 'JAMIU', 'ROCKY',
            'CHIBUZOR', 'JOE', 'KUNLE', 'TOLU', 'ADE'
        ];

        $diasporaNominees = [
            'OZO', 'KAZEEM', 'SALIM', 'IJ', 'HOPE', 'OVIE', 'OKEIMUTE', 'SPIDY', 'FAMILY MAN', 'DARE',
            'MAYOWA', 'TWIST', 'SINGA', 'EBUKA', 'HOMMIE', 'OGUH', 'ONYX'
        ];

        $goalkeeperNominees = ['BASSEY', 'ATANDA', 'OLUMIDE'];

        sort($defenderNominees);
        sort($forwardNominees);
        sort($midfieldNominees);
        sort($diasporaNominees);
        sort($goalkeeperNominees);

        // Get category IDs
        $allCategoryIds = Category::pluck('id')->all();

        // Get specific category IDs for goalkeepers and others
        $defenderCategoryId = Category::where('name', 'BEST DEFENDER XPRO - 2025')->value('id');
        $forwardCategoryId = Category::where('name', 'BEST ATTACKER XPRO - 2025')->value('id');
        $midfieldCategoryId = Category::where('name', 'BEST MIDFIELDER XPRO - 2025')->value('id');
        $diasporaCategoryId = Category::where('name', 'BEST DIASPORA XPRO - 2025')->value('id');
        $longDistanceCategoryId = Category::where('name', 'BEST LONG DISTANCE XPRO - 2025')->value('id');
        $goalkeeperCategoryId = Category::where('name', 'BEST GOALKEEPER XPRO - 2025')->value('id');

        // ** Filter out categories for certain nominees **
        // Remove categories where goalkeepers, diaspora, or others should not be included
        $excludedCategoryIds = [
            $goalkeeperCategoryId,
            $defenderCategoryId,
            $forwardCategoryId,
            $midfieldCategoryId,
            $diasporaCategoryId,
            $longDistanceCategoryId
        ];

        // Filter out the categories from the general list
        $filteredCategoryIds = array_diff($allCategoryIds, $excludedCategoryIds);

        // Loop through each nominee and create them
        foreach (['defender' => $defenderNominees, 'forward' => $forwardNominees, 'midfield' => $midfieldNominees] as $categoryKey => $nominees) {
            foreach ($nominees as $nomineeName) {
                // Create the nominee
                $nominee = Nominee::create(['name' => $nomineeName]);

                $categoryIds = array_merge($filteredCategoryIds, [$longDistanceCategoryId]);
                switch ($categoryKey) {
                    case 'defender':
                        $categoryIds[] = $defenderCategoryId;
                        break;
                    case 'forward':
                        $categoryIds[] = $forwardCategoryId;
                        break;
                    case 'midfield':
                        $categoryIds[] = $midfieldCategoryId;
                        break;
                }

                $nominee->categories()->attach($categoryIds);
            }
        }

        foreach ($diasporaNominees as $diasporaName) {
            $diasporaNominee = Nominee::create(['name' => $diasporaName]);

            $categoryIds = array_merge($filteredCategoryIds, [$diasporaCategoryId]);
            $diasporaNominee->categories()->attach($categoryIds);
        }

        foreach ($goalkeeperNominees as $goalkeeperName) {
            $goalkeeperNominee = Nominee::create(['name' => $goalkeeperName]);

            $categoryIds = array_diff($allCategoryIds, [$defenderCategoryId, $forwardCategoryId, $midfieldCategoryId]);
            $goalkeeperNominee->categories()->attach($categoryIds);
        }
    }
}
