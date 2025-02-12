<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PurchasedMail extends Mailable
{
    use Queueable, SerializesModels;

     /**
     * Create a new message instance.
     *
     * @return void
     */
    public $organization_name;
    public $username;
    public $plan_name;
    public $amount;
    public $currency;
    public $expairy;
    public $invoice;

    public function __construct($username,$organization_name,$invoice,$expairy,$plan_name,$currency,$amount)
    {
        $this->organization_name = $organization_name;
        $this->username = $username;
        $this->plan_name = $plan_name;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->expairy = $expairy;
        $this->invoice = $invoice;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Thank you for Staying with WorkAround")
                ->view('emails.purchase-plan-mail')  // The view for your email content
                ->with([
                    'organization_name' => $this->organization_name,
                    'username' => $this->username,
                    'plan_name' => $this->plan_name,
                    'amount' => $this->amount,
                    'currency' => $this->currency,
                    'expairy' => $this->expairy,
                    'invoice' => $this->invoice
                ]);
    }
}
