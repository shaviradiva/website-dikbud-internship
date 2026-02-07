<?php

namespace App\Mail;

use App\Models\InternshipApplicant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InternshipApplicationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $applicant;

    /**
     * Create a new message instance.
     */
    public function __construct(InternshipApplicant $applicant)
    {
        $this->applicant = $applicant;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Pendaftar Internship Baru - ' . $this->applicant->name)
            ->view('emails.internship-application-notification');
    }
}
