<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $dataArray;

public function __construct($dataArray)
{
    $this->dataArray = $dataArray;
}

public function build()
{
    return $this->view('emails.reminder')
        ->with(['dataArray' => $this->dataArray])
        ->subject('Reminder: Your Upcoming Event Session');
}

}
