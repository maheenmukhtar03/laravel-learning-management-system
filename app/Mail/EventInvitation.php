<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\EventDocument;


class EventInvitation extends Mailable
{
    use Queueable, SerializesModels;
    protected $eventSession;
    protected $username; 
    protected $numberOfDays;
    protected $eventSessionDays;
    protected $outlookToken;

    public $eventFiles;
    /**
     * Create a new message instance.
     */
   
    public function __construct($eventSession, $username, $eventSessionDays,$outlookToken)
{
    $this->eventSession = $eventSession;
    $this->username = $username; // Store the username
    $this->eventSessionDays = $eventSessionDays; // Store the event session days
    $this->outlookToken = $outlookToken;
}

public function build()
{
    $mail = $this->view('mail.eventinvitation', [
        'eventSession' => $this->eventSession,
        'username' => $this->username,
        'numberOfDays' =>count($this->eventSessionDays),
        'eventSessionDays' => $this->eventSessionDays,
        'outlookToken' => $this->outlookToken,
    ])->subject('Event Invitation');

    return $mail;
}


}
