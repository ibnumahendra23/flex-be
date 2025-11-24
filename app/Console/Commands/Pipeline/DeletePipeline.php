<?php

namespace App\Console\Commands\Pipeline;

use App\Models\Pipeline;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DeletePipeline extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-pipeline';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete pipeline after 24 hours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        return DB::transaction(function () {
            Pipeline::where('created_at', '<', now()->subDays(1))
                ->chunk(10)
                ->each(function (Collection $pipelines) {
                    $pipelines->each(function (Pipeline $pipeline) {
                        $pipeline->delete();
                    });
                });
        });
    }
}
