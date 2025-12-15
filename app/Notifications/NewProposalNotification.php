<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewProposalNotification extends Notification
{
    use Queueable;
    protected $student_proposal,$proposal, $addedBy;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($student_proposal,$proposal, $addedBy)
    {
        $this->student_proposal = $student_proposal;
        $this->proposal    = $proposal;
        $this->addedBy     = $addedBy; 
         
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toDatabase($notifiable)
    {
        return [
            'student_proposal'  => $this->student_proposal,// ticket information
            'proposal' => $this->proposal, // creator
            'addedBy' => $this->addedBy, // creator 
            'user'    => $notifiable // send
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
