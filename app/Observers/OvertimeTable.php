<?php

namespace App\Observers;

use App\Models\Overtime;
use App\Models\User;
use Carbon\Carbon;
use App\Notifications\RealTimeNotification;

class OvertimeTable
{
    public function updated(Overtime $overtime)
    {
        if($overtime->isDirty('manajer') && $overtime->manajer === 'diterima') {
            // memberikan notif ke admin
            $message = config('whatsapp.admin.ManajerApproval');

            $tanggalspl = Carbon::parse($overtime->tanggalspl)->locale('id')->settings(['formatFunction' => 'translatedFormat'])->format('l d-m-Y');
            $message = sprintf($message, $overtime->nomor, $tanggalspl);

            $people = "";
            $i = 1;
            foreach($overtime->detail as $key => $row) {
                $people .= $i.". ".$row->nama.'
';
                $i++;
            }
            
            // $message = str_replace("<<br>>", urlencode("\n"), $message);
            $message = str_replace("<<loop>>", $people, $message);

            $services = new \App\Services\ExportService();

            $user = User::find($overtime->created_by);
            $number = $user->kontak ?? '081394420922';

            // mengirim whatsapp ke admin jika di acc manager
            // $approval = $services->sendNotif($number, $message);

            $notif = config('notificationmessage.spl.ManajerApproval');
            $notif = sprintf($notif, $overtime->pemohon, $tanggalspl);

            $users = User::whereHas('div', function($query) {
                $query->where('id', 3);
            })
            ->orWhere('id', 1)
            ->orWhere('id', $overtime->created_by)
            ->get();
            
            foreach ($users as $user) {
                $user->notify(new RealTimeNotification($overtime, $notif));
            }

            return []; // $approval;
        }

        // memberikan notifikasi jika ada revisi makan
        if($overtime->isDirty('is_revisi_makan') && $overtime->is_revisi_makan === 1) {

        }
    }
}
