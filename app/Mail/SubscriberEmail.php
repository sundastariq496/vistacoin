<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriberEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $subscriber;
    
    public function __construct()
    {
        $this->subscriber = $subscriber;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('no-reply@vistacoin.io', 'VistaCoin')
        ->subject('[VistaCoin] Welcome to Vista Newsletter')
        ->view('mail.subscribers');
        // ->attach(public_path('/assets/images/fontend_logo').'/logo_dashboard.png', [
        //           'as' => 'logo_dashboard.png',
        //           'mime' => 'image/png',
        // ]);
    }
}
