<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Overtime;
use App\Models\OvertimeWhatsapp;
use Carbon\Carbon;

class SplApproval extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:spl-approval {argument?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Logika untuk eksekusi perintah
        $argument = $this->argument('argument');

        $data = OvertimeWhatsapp::where('is_send', 0)->get();

        $count = 1;

        // dd(env('FONNTE_TOKEN'));
        foreach($data as $row) {
            $message = sprintf('Kepada Yth. Bapak/Ibu Pimpinan Departemen %s, admin telah membuat SPL. Jika ingin approve, klik link berikut: %s', $row->atasan, $row->link);

            $services = new \App\Services\ExportService();

            // mengirim whatsapp ke admin jika di acc manager
            $approval = json_decode($services->sendNotif($row->atasan_kontak, $message));
            if ($approval && $approval->status) {
                $row->update([
                    'is_send' => 1,
                ]);
    
                $count++;
            }
            else 
                $this->info('Perintah gagal dijalankan :' . $approval->reason);

            if ($count % 10 == 0) {
                sleep(10);
            }
            else 
                sleep(2);
        }

        return 0;
    }
}
