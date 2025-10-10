<?php

namespace App\Console\Commands\Pipeline;

use App\Enums\QuoteStatusEnum;
use App\Models\Pipeline;
use App\Models\Quote;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CreateQuptePipeline extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-quote-pipeline';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create quote pipeline';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        return DB::transaction(function () {
            Quote::where('status', QuoteStatusEnum::SENT->value)
                ->where('expiration_date', '<', now()->format('Y-m-d'))->chunk(10)->each(function (Collection $quotes) {
                    $pipelines = [];
                    foreach ($quotes as $quote) {
                        if ($quote->expiration_date < now()) {
                            $pipelines[] = Pipeline::create([
                                'moduleable_id' => $quote->id,
                                'moduleable_type' => Quote::class,
                                'company_id' => $quote->company_id,
                            ]);
                        }
                    }
                    Pipeline::insert($pipelines);
                });
        });
    }
}
