<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewCustomerWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $customer;

    /**
     * Create a new message instance.
     */
    public function __construct($customer)
    {
        $this->customer = $customer;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Welcome to Eye Equip!')
                    ->view('emails.new_customer_welcome')
                    ->with([
                        'name' => $this->customer->name,
                        'email' => $this->customer->email,
                    ]);
    }
}