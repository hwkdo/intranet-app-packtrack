<?php

declare(strict_types=1);

namespace Hwkdo\IntranetAppPacktrack\Notifications;

use App\Models\User;
use Hwkdo\IntranetAppBase\Notifications\IntranetNotification;
use Hwkdo\IntranetAppPacktrack\IntranetAppPacktrack;
use Hwkdo\IntranetAppPacktrack\Models\IntranetAppPacktrackSettings;
use Hwkdo\IntranetAppPacktrack\Models\Paket;
use Illuminate\Notifications\Messages\MailMessage;

class PaketEmpfangNotification extends IntranetNotification
{
    public function __construct(
        public readonly User $empfaenger,
        public readonly string $packetdienst,
        public readonly int $anzahl,
        public readonly ?string $lieferant,
        public readonly ?string $bemerkung,
    ) {
        parent::__construct();
    }

    public function typeKey(): string
    {
        return 'packtrack.paket_empfang';
    }

    public function toMail(object $notifiable): MailMessage
    {
        $anzahlGesamt = Paket::nichtAbgeholtFuerUser($this->empfaenger->id)->count();
        $settings = IntranetAppPacktrackSettings::current()?->settings;
        $oeffnungszeiten = $settings?->oeffnungszeiten ?? 'Mo–Fr 8:00–16:00 Uhr';

        $eingang = $this->anzahl === 1
            ? 'Es ist ein Paket für Sie eingegangen'
            : 'Es sind '.$this->anzahl.' Pakete für Sie eingegangen';

        $offen = $anzahlGesamt === 1
            ? 'Zur Abholung liegt insgesamt 1 Paket bereit.'
            : 'Zur Abholung liegen insgesamt '.$anzahlGesamt.' Pakete bereit.';

        return (new MailMessage)
            ->subject('Pakete an der Poststelle')
            ->line($eingang.' ('.$this->packetdienst.').')
            ->line($offen)
            ->line('Öffnungszeiten: '.$oeffnungszeiten)
            ->action('Packtrack öffnen', route('apps.packtrack.index'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->inboxPayload(
            title: 'Pakete an der Poststelle',
            body: ($this->anzahl === 1 ? 'Ein Paket ist' : $this->anzahl.' Pakete sind').' eingegangen ('.$this->packetdienst.').',
            url: route('apps.packtrack.index'),
            appIdentifier: IntranetAppPacktrack::identifier(),
        );
    }
}
