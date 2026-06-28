<?php

namespace App\Notifications;

use App\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(protected Job $job, protected string $oldStatus)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'log'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Statut de candidature mis à jour')
            ->line("La candidature \"{$this->job->title}\" a changé de statut.")
            ->line('Ancien statut : '.Job::statuses()[$this->oldStatus])
            ->line('Nouveau statut : '.$this->job->status_label)
            ->action('Voir la candidature', url(route('jobs.show', $this->job)))
            ->line('Merci d’utiliser votre Job Tracker.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'job_id' => $this->job->id,
            'title' => $this->job->title,
            'old_status' => $this->oldStatus,
            'new_status' => $this->job->status,
        ];
    }
}
