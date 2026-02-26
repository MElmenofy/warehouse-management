<?php

namespace App\Jobs;

use App\Mail\OtpEmail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendUserOtpNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function handle(): void
    {
        try {
            // ✅ Send OTP via SMS
           sendOtp($this->user->phone, $this->user->otp);
        } catch (\Throwable $e) {
            Log::error('Failed to send OTP via SMS.', [
                'user_id' => $this->user->id,
                'phone' => $this->user->phone,
                'error' => $e->getMessage(),
            ]);
        }

//        try {
//            if (filter_var($this->user->email, FILTER_VALIDATE_EMAIL)) {
//                Mail::to($this->user->email)->send(new OtpEmail($this->user->otp));
//            } else {
//                Log::warning('Skipped sending OTP via email — invalid email format.', [
//                    'user_id' => $this->user->id,
//                    'email' => $this->user->email,
//                ]);
//            }
//        } catch (\Throwable $e) {
//            Log::error('Failed to send OTP via email.', [
//                'user_id' => $this->user->id,
//                'email' => $this->user->email,
//                'error' => $e->getMessage(),
//            ]);
//        }
    }

}
