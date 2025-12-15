<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class RequirementDocInfoNotification extends Notification
{
    use Queueable;
    protected $req_doc,$student_proposal,$action, $addedBy;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($req_doc,$student_proposal,$action, $addedBy)
    {
        $this->req_doc = $req_doc;
        $this->student_proposal = $student_proposal;
        $this->action    = $action;
        $this->addedBy        = $addedBy;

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
            'req_doc'  => $this->req_doc,// ticket information
            'student_proposal'  => $this->student_proposal,// ticket information
            'action' => $this->action, // creator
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
