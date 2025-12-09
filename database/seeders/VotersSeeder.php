<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nominee;
use App\Models\Voter;

class VotersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nomineeNames = Nominee::pluck('name')->toArray();

        foreach ($nomineeNames as $nomineeName) {
            Voter::create([
                'name' => $nomineeName,
            ]);
        }
    }
}
