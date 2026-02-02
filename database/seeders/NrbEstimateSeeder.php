<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\NrbEstimate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NrbEstimateSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $estimates = [
            // Gulf States (Largest NRB populations)
            ['country_code' => 'SA', 'country_name' => 'Saudi Arabia', 'estimate_display' => '~1.3M', 'is_highlighted' => true, 'coordinates' => [23.8859, 45.0792]],
            ['country_code' => 'AE', 'country_name' => 'United Arab Emirates', 'estimate_display' => '~1.1M', 'is_highlighted' => true, 'coordinates' => [23.4241, 53.8478]],
            ['country_code' => 'KW', 'country_name' => 'Kuwait', 'estimate_display' => '~380K', 'is_highlighted' => true, 'coordinates' => [29.3117, 47.4818]],
            ['country_code' => 'QA', 'country_name' => 'Qatar', 'estimate_display' => '~260K', 'is_highlighted' => true, 'coordinates' => [25.3548, 51.1839]],
            ['country_code' => 'OM', 'country_name' => 'Oman', 'estimate_display' => '~140K', 'is_highlighted' => true, 'coordinates' => [21.4735, 55.9754]],

            // Southeast Asia
            ['country_code' => 'MY', 'country_name' => 'Malaysia', 'estimate_display' => '~1.0M', 'is_highlighted' => true, 'coordinates' => [4.2105, 101.9758]],
            ['country_code' => 'SG', 'country_name' => 'Singapore', 'estimate_display' => '~200K', 'is_highlighted' => true, 'coordinates' => [1.3521, 103.8198]],

            // Western Countries
            ['country_code' => 'GB', 'country_name' => 'United Kingdom', 'estimate_display' => '~500K', 'is_highlighted' => true, 'coordinates' => [55.3781, -3.4360]],
            ['country_code' => 'US', 'country_name' => 'United States', 'estimate_display' => '~300K', 'is_highlighted' => true, 'coordinates' => [37.0902, -95.7129]],
            ['country_code' => 'IT', 'country_name' => 'Italy', 'estimate_display' => '~163K', 'is_highlighted' => true, 'coordinates' => [41.8719, 12.5674]],
            ['country_code' => 'CA', 'country_name' => 'Canada', 'estimate_display' => '~100K', 'is_highlighted' => true, 'coordinates' => [56.1304, -106.3468]],
            ['country_code' => 'AU', 'country_name' => 'Australia', 'estimate_display' => '~51K', 'is_highlighted' => true, 'coordinates' => [-25.2744, 133.7751]],

            // East Asia
            ['country_code' => 'JP', 'country_name' => 'Japan', 'estimate_display' => '~60K', 'is_highlighted' => true, 'coordinates' => [36.2048, 138.2529]],
        ];

        foreach ($estimates as $data) {
            $country = Country::where('iso', $data['country_code'])->first();

            if ($country) {
                NrbEstimate::updateOrCreate(
                    ['country_id' => $country->id],
                    [
                        'estimate_display' => $data['estimate_display'],
                        'is_highlighted' => $data['is_highlighted'],
                        'coordinates' => $data['coordinates'],
                    ]
                );
            }
        }
    }
}
