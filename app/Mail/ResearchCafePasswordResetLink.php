<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Password;
use App\Models\ResearchCafe;

class ResearchCafePasswordResetLink extends Mailable
{
    use Queueable, SerializesModels;

    public $student, $info;

    public function __construct(ResearchCafe $student)
    {
        $this->student=$student;
        $this->info['header']="Set a New Password";
        $this->info['token']=Password::broker('researchcafes')->createToken($student);

        $token = $this->info['token'];
        $email = $student->email; 
        $combined = $token . '::' . $email; 
       
        $this->info['token_email'] = base64_encode($combined);   

        \DB::table('password_resets')->updateOrInsert(
            ['email' => $student->email], [
                'token' => bcrypt($this->info['token']),
                'created_at'=>now()
            ]
        );
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(
            "notification@researchadmission.com"
        )->view(
            'email.research_cafe_password_reset_link'
        )->subject('Research Café : Reset Your Password');
    }
}
