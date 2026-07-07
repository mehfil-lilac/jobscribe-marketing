<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\SystemSetting::updateOrCreate(
            ['key' => 'franchise_terms_and_conditions'],
            ['value' => "<h1>Franchise Terms and Conditions</h1>\n<p>By proceeding, you agree to abide by all operational, technical, and branding standards set forth by JobScribe Marketing. You agree that all regions assigned are subject to performance reviews and may be revoked if minimum quota expectations are not met.</p>"]
        );

        \App\Models\SystemSetting::updateOrCreate(
            ['key' => 'franchise_blank_agreement_pdf'],
            ['value' => ""]
        );
    }
}
