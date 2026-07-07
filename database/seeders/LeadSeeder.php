<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Industry;
use App\Models\Location;
use App\Models\LeadSource;
use App\Models\LeadStatus;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $industries = [
            'Software/IT',
            'Education',
            'Marketing/Advertising',
            'Healthcare',
            'Manufacturing',
            'Retail/FMCG',
            'Real Estate',
            'Finance',
            'Automotive',
            'Consulting'
        ];

        foreach ($industries as $industry) {
            Industry::firstOrCreate(['name' => $industry]);
        }

        $locations = [
            'Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Thrissur', 'Kollam',
            'Kannur', 'Kottayam', 'Alappuzha', 'Palakkad', 'Malappuram',
            'Pathanamthitta', 'Idukki', 'Kasaragod', 'Wayanad', 'Ernakulam',
            'Kottakkal', 'Tirur', 'Manjeri', 'Ponnani', 'Kothamangalam',
            'Muvattupuzha', 'Aluva', 'Angamaly', 'Perumbavoor', 'Cherthala',
            'Kayamkulam', 'Thiruvalla', 'Chengannur', 'Adoor', 'Punalur',
            'Kottarakkara', 'Karunagappally', 'Varkala', 'Attingal', 'Nedumangad',
            'Neyyattinkara', 'Chalakudy', 'Irinjalakuda', 'Kodungallur', 'Kunnamkulam',
            'Guruvayur', 'Shornur', 'Ottapalam', 'Mannarkkad', 'Chittur',
            'Vadakara', 'Koyilandy', 'Thamarassery', 'Thalassery', 'Payyanur',
            'Taliparamba', 'Kanhangad', 'Manjeshwar', 'Kalpetta', 'Sulthan Bathery',
            'Mananthavady', 'Munnar', 'Thodupuzha', 'Kattappana', 'Kumily'
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate(['name' => $location]);
        }

        $sources = [
            'Website Form',
            'LinkedIn',
            'Referral',
            'Cold Call',
            'Email Campaign',
            'Networking Event',
            'Facebook/Instagram Ads',
            'Direct Walk-in'
        ];

        foreach ($sources as $source) {
            LeadSource::firstOrCreate(['name' => $source]);
        }

        $statuses = [
            'New', 'Contacted', 'Interested', 'Not Interested',
            'Escalated', 'Rejected', 'Negotiation', 'Proposal Sent', 'Purchased'
        ];

        foreach ($statuses as $status) {
            LeadStatus::firstOrCreate(['name' => $status]);
        }
    }
}
