<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExpireDiscountCampaigns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'campaigns:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate expired discount campaigns';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredCampaigns = \App\Models\DiscountCampaign::where('is_active', true)
            ->where('ends_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expiredCampaigns as $campaign) {
            $campaign->update(['is_active' => false]);
            $count++;
            $this->info("Expired: {$campaign->name}");
        }

        if ($count > 0) {
            $this->info("Deactivated {$count} expired campaign(s).");
        } else {
            $this->info("No expired campaigns found.");
        }

        return 0;
    }
}
