<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Application;

class AdmissionApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $pdfData;

    public function __construct(Application $application, $pdfData = null)
    {
        $this->application = $application;
        $this->pdfData = $pdfData;
    }

    public function build()
    {
        $email = $this->subject('Your Admission Approved — University of Dhaka')
                      ->markdown('emails.admission.approved')
                      ->with(['application' => $this->application]);

        if($this->pdfData){
            $email->attachData($this->pdfData, 'admission_card_'.$this->application->admission_card_number.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        }

        return $email;
    }
}
