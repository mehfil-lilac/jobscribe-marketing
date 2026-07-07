<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;
use App\Models\User;
use App\Models\LeadStatusLog;
use Faker\Factory as Faker;
use Carbon\Carbon;

class DemoLeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        $industries = ['Software/IT', 'Education', 'Marketing/Advertising', 'Healthcare', 'Manufacturing', 'Real Estate', 'Finance'];
        $locations = ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Thrissur', 'Kollam'];
        $sources = ['Website Form', 'LinkedIn', 'Referral', 'Cold Call', 'Facebook/Instagram Ads'];
        $statuses = ['New', 'Contacted', 'Interested', 'Not Interested', 'Escalated', 'Rejected', 'Negotiation', 'Proposal Sent', 'Purchased'];
        
        $users = User::all();
        if ($users->count() === 0) {
            return;
        }

        for ($i = 0; $i < 30; $i++) {
            $createdDate = Carbon::now()->subDays(rand(1, 60));
            $addedBy = $users->random();
            
            $currentStatus = $faker->randomElement($statuses);

            $lead = Lead::create([
                'company_name' => $faker->company,
                'location' => $faker->randomElement($locations),
                'industry' => $faker->randomElement($industries),
                'lead_source' => $faker->randomElement($sources),
                'phone' => $faker->numerify('+91##########'),
                'whatsapp' => $faker->numerify('+91##########'),
                'website' => 'https://www.' . $faker->domainName,
                'address' => $faker->address,
                'contact_person_name' => $faker->name,
                'contact_person_phone' => $faker->numerify('+91##########'),
                'contact_person_address' => $faker->address,
                'status' => $currentStatus,
                'added_by' => $addedBy->id,
                'created_at' => $createdDate,
                'updated_at' => $createdDate,
            ]);

            // Add logs to simulate the timeline
            $numLogs = rand(2, 5);
            $logDate = $createdDate->copy();
            
            $previousStatus = 'New';
            
            // Create initial 'New' log
            LeadStatusLog::create([
                'lead_id' => $lead->id,
                'old_status' => null,
                'new_status' => 'New',
                'comment' => 'Lead imported/created via ' . $lead->lead_source,
                'changed_by' => $addedBy->id,
                'created_at' => $logDate,
                'updated_at' => $logDate,
            ]);
            
            if ($currentStatus !== 'New') {
                for ($j = 0; $j < $numLogs; $j++) {
                    $logDate->addHours(rand(2, 48));
                    $changer = $users->random();
                    
                    // The last log should be the current status
                    $nextStatus = ($j === $numLogs - 1) ? $currentStatus : $faker->randomElement($statuses);
                    
                    if ($nextStatus === $previousStatus) {
                        continue;
                    }
                    
                    LeadStatusLog::create([
                        'lead_id' => $lead->id,
                        'old_status' => $previousStatus,
                        'new_status' => $nextStatus,
                        'comment' => $faker->sentence(rand(4, 10)),
                        'changed_by' => $changer->id,
                        'created_at' => $logDate,
                        'updated_at' => $logDate,
                    ]);
                    
                    $previousStatus = $nextStatus;
                }
            }
        }
    }
}
