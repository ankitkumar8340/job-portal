<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserSkill;
use App\Models\ActivityLog;
use Carbon\Carbon;

class ExpireSkills extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'skills:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically detect and downgrade expired verified skills, updating candidate trust scores accordingly.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Scanning database for expired skills...');

        $expiredSkills = UserSkill::where('verified_until', '<', Carbon::now())
            ->where('trust_score', '>', 30) // Minimum trust floor for expired skills
            ->with(['user', 'skill'])
            ->get();

        $count = $expiredSkills->count();
        $this->info("Found {$count} expired skills.");

        foreach ($expiredSkills as $userSkill) {
            // Lower the trust score by 20 points due to lack of monthly re-verification
            $oldTrust = $userSkill->trust_score;
            $newTrust = max(30, $oldTrust - 20);

            $userSkill->update([
                'trust_score' => $newTrust,
                'verified_score' => null, // Reset score until retested
                'cheating_risk' => 'Medium' // Flag as elevated risk until re-verified
            ]);

            // Log activity for profile
            ActivityLog::create([
                'user_id' => $userSkill->user_id,
                'action_text' => "Verified skill certification for " . $userSkill->skill->name . " expired. Trust rating adjusted from " . $oldTrust . " to " . $newTrust,
                'type' => 'verification_status'
            ]);

            $this->line("Downgraded trust score for User ID {$userSkill->user_id} on skill {$userSkill->skill->name} from {$oldTrust} to {$newTrust}.");
        }

        $this->info('Expiration scan complete.');
        return Command::SUCCESS;
    }
}
