<?php

namespace App\Notifications;

use App\Models\ReeducationSession;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SeanceTermineeNotification extends Notification
{
    use Queueable;

    public function __construct(public ReeducationSession $session) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $patient = $this->session->patient;

        return [
            'titre' => 'Séance terminée',
            'message' => sprintf(
                '%s a terminé une séance (%s, %s) avec %s%% de réussite.',
                $patient?->nomComplet() ?? 'Un patient',
                str_replace('_', ' ', $this->session->mode),
                str_replace('_', ' ', $this->session->niveau),
                $this->session->pourcentage_reussite ?? 0
            ),
            'session_id' => $this->session->id,
            'patient_id' => $patient?->id,
            'url' => $patient ? route('patients.dashboard', $patient) : null,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $patient = $this->session->patient;

        return (new MailMessage)
            ->subject('Séance de rééducation terminée — '.($patient?->nomComplet() ?? 'Patient'))
            ->line(sprintf(
                '%s vient de terminer une séance avec %s%% de réussite.',
                $patient?->nomComplet() ?? 'Le patient',
                $this->session->pourcentage_reussite ?? 0
            ))
            ->action('Voir le détail', $patient ? route('patients.dashboard', $patient) : url('/'));
    }
}
