<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormEmail extends Mailable
{
    use Queueable, SerializesModels;
    
    public $contact;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    

    public function __construct($contact)
    {
        $this->contact = $contact;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return $this->view('view.name');
        return $this->from('do-not-reply@peacecoin.io', 'VistaCoin')
        ->subject('[VistaCoin] Contact Us Form')
        ->view('mail.contact-us');
        // ->attach(public_path('/assets/images/fontend_logo').'/logo_dashboard.png', [
        //           'as' => 'logo_dashboard.png',
        //           'mime' => 'image/png',
        // ]);
    }
}
