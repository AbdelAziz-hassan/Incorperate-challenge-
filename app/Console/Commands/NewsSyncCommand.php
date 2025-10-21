<?php

namespace App\Console\Commands;

use App\Domains\News\Services\NewsSyncService;
use App\Models\DataSource;
use Illuminate\Console\Command;

class NewsSyncCommand extends Command
{
    protected $signature = 'news:sync 
        {--q= : search query}
        {--from= : YYYY-MM-DD}
        {--to= : YYYY-MM-DD}
        {--pageSize=50 : page size (provider-dependent caps)}';

    protected $description = 'Fetch live articles from providers and upsert into DB';

    public function handle(NewsSyncService $sync): int
    {
        $sources = DataSource::pluck('id')->toArray();
        $filters = [];

        $possibleOptions = [
            'q'        => $this->option('q'),
            'from'     => $this->option('from'),
            'to'       => $this->option('to'),
            'pageSize' => (int)$this->option('pageSize'), 
        ];
        foreach ($possibleOptions as $key => $value) {
            if ($value !== null && $value !== '') {
                $filters[$key] = $value;
            }
        }

        $stats = $sync->sync($sources, $filters);

        return self::SUCCESS;
    }
}
