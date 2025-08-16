<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Daftarkan semua custom command di sini.
     */
    protected $commands = [
        \App\Console\Commands\CancelExpiredTransactions::class,
    ];

    /**
     * Jadwalkan semua command artisan yang ingin dijalankan otomatis.
     */
    protected function schedule(Schedule $schedule)
    {
        // Jalankan command cancel-expired setiap menit
        $schedule->command('transactions:cancel-expired')->everyMinute();
    }

    /**
     * Daftarkan route console artisan command (jika ada).
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
