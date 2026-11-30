<?php

declare(strict_types=1);

namespace Hwkdo\IntranetAppPacktrack\Notifications;

use App\Models\User;
use Hwkdo\IntranetAppBase\Notifications\IntranetNotification;
use Hwkdo\IntranetAppPacktrack\IntranetAppPacktrack;
use Illuminate\Notifications\Messages\MailMessage;

class PaketReminderNotification extends IntranetNotification
{
    public function __construct(
        public readonly User $empfaenger,
        public readonly int $anzahlOffen,
    ) {
        parent::__construct();
    }

    public function typeKey(): string
    {
        return 'packtrack.paket_reminder';
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Erinnerung: Pakete abholen')
            ->line($this->anzahlOffen === 1
                ? 'Sie haben noch ein Paket an der Poststelle. Bitte holen Sie es ab.'
                : 'Sie haben noch '.$this->anzahlOffen.' Pakete an der Poststelle. Bitte holen Sie sie ab.')
            ->action('Packtrack öffnen', route('apps.packtrack.index'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->inboxPayload(
            title: 'Pakete warten auf Abholung',
            body: $this->anzahlOffen === 1
                ? 'Ein Paket wartet auf Abholung.'
                : $this->anzahlOffen.' Pakete warten auf Abholung.',
            url: route('apps.packtrack.index'),
            appIdentifier: IntranetAppPacktrack::identifier(),
        );
    }
}
