<?php

declare(strict_types=1);

namespace Hwkdo\IntranetAppPacktrack\Support;

/**
 * Platzhalter-Lieferant aus dem Legacy-Packtrack.
 *
 * Der Button „Unbekannt“ setzt die Lieferantennummer 7000720
 * (Legacy: Vuex-Getter getUnbekannterLieferant und Config unbekannter_lieferant_id).
 */
final class UnbekannterLieferant
{
    public const NUMMER = '7000720';

    public const ANZEIGENAME = 'Unbekannt';

    public static function ist(?string $lieferantennummer): bool
    {
        return $lieferantennummer === self::NUMMER;
    }

    public static function option(?object $stammdaten): object
    {
        $name = $stammdaten?->lieferantenname;

        if ($stammdaten !== null && filled($name)) {
            return $stammdaten;
        }

        return (object) [
            'lieferantennummer' => self::NUMMER,
            'lieferantenname' => self::ANZEIGENAME,
        ];
    }

    public static function anzeigename(?object $stammdaten): string
    {
        $name = $stammdaten?->lieferantenname;

        return filled($name) ? (string) $name : self::ANZEIGENAME;
    }
}
