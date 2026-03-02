<?php

namespace App\Console\Commands;

use App\Models\BookInventar;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CacheBenchmarkBooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:benchmark-books {--times=100}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Benchmark File va Redis cache BookInventar modeli uchun (1 million yozuv bilan)';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $times = (int) $this->option('times');
        $drivers = ['file', 'redis'];

        foreach ($drivers as $driver) {
            config(['cache.default' => $driver]);
            Cache::flush();

            $this->info("=== {$driver} cache testi ===");

            $total = 0;
            for ($i = 0; $i < $times; $i++) {
                // Har safar random rfid_tag_id tanlaymiz
                $rfid = BookInventar::inRandomOrder()->value('rfid_tag_id');

                $key = "book_inventar:$rfid";

                $start = microtime(true);

                $bookInventar = Cache::remember($key, 60, function () use ($rfid) {
                    return BookInventar::with(['book', 'debtor'])
                        ->where('rfid_tag_id', $rfid)
                        ->first();
                });

                $time = round((microtime(true) - $start) * 1000, 2);
                $total += $time;

                $this->line("Run #".($i+1)." → {$time} ms");
            }

            $avg = round($total / $times, 2);
            $this->info(">>> {$driver} cache o‘rtacha: {$avg} ms\n");
        }

        return Command::SUCCESS;
    }
}
