<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewInviteNotification extends Notification
{
    use Queueable;
    protected $supervisor,$action_type;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($supervisor,$action_type, $project=NULL)
    {
        $this->supervisor         = $supervisor;
        $this->action_type        = $action_type;
        $this->project            = $project;
        //$this->addedBy        = $addedBy; 
         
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
            'supervisor'  => $this->supervisor,// ticket information
            'action_type' => $this->action_type, // creator
            'project'     => $this->project, // creator
           // 'addedBy' => $this->addedBy, // creator 
            'user'        => $notifiable // send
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
