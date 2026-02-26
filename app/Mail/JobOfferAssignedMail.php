<?php

namespace App\Mail;

use App\Models\User;
use App\Models\JobOffer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobOfferAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $engineer;
    public $jobOffer;
    public $companyName;

    public function __construct(User $engineer, JobOffer $jobOffer, string $companyName)
    {
        $this->engineer = $engineer;
        $this->jobOffer = $jobOffer;
        $this->companyName = $companyName;
    }

    public function build()
    {
        return $this->markdown('emails.job-offers.assigned')
                    ->subject('New Job Offer Assignment')
                    ->with([
                        'engineer' => $this->engineer,
                        'jobOffer' => $this->jobOffer,
                        'companyName' => $this->companyName
                    ]);
    }
}
