<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class DocumentExpirationNotificationMessage extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $setting;
    public $supplier;
    public $expired_files;
    public $msg;

    /**
     * Create a new message instance.
     *
     * @param $setting
     * @param $user
     * @param $token
     */
    public function __construct($user,$setting,$supplier,$expired_files,$msg)
    {
        $this->user = $user;
        $this->setting = $setting;
        $this->supplier = $supplier;
        $this->expired_files = $expired_files;
        $this->msg = $msg;

        if($this->user->firstname != '') {
            $this->user->username = $this->user->firstname;
        } else {
            $exploded_username = explode("@", $this->user->username);
            $this->user->username = $exploded_username[0];
        }
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.supplier.applicant.document-expiration-notification-message')
            ->text('mail.supplier.applicant.document-expiration-notification-message_plain')
            ->subject('Supplier Document Expiration Notification');
    }
}
