<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Permission;

class PermissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $path;
    public $attach;
    public $permission;
    /**
     * Create a new message instance.
     */
    public function __construct(Permission $permission, $path, $attach)
    {
        $this->path = $path;
        $this->attach = $attach;
        $this->permission = $permission;
    }

    public function build()
    {
        $mail = $this->view('pages.permission.permission_mail')
                ->with([
                    'permission' => $this->permission,
                ])
                ->subject('Submition anda')
                ->cc('gopin.ipin@gmail.com')
                ->attach($this->path, [
                    'as' => 'permission.pdf',
                    'mime' => 'application/pdf',
                ]);

        if ($this->attach != null) {
            $extension = pathinfo($this->attach, PATHINFO_EXTENSION);
            
            $mail->attach($this->attach, [
                'as' => 'lampiran.' . $extension,
                'mime' => 'application/' . $extension,
            ]);
        }

        return $mail;
    }
}
