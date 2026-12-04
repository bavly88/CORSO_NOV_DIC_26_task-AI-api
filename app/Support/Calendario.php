<?php

namespace App\Support;

use Carbon\CarbonInterface;

class Calendario
{
    public static function perPrompt(int $giorniFuturi = 7, int $giorniPassati = 3): string
    {
        $oggi = now()->locale('it');

        $righe = [
            'Oggi: ' . $oggi->isoFormat('dddd D MMMM YYYY') . ' (' . $oggi->toDateString() . ').',
            'Riferimenti: ieri ' . $oggi->copy()->subDay()->toDateString()
                . ', prox lun ' . $oggi->copy()->next(CarbonInterface::MONDAY)->toDateString()
                . ', prox ven ' . $oggi->copy()->next(CarbonInterface::FRIDAY)->toDateString() . '.',
        ];

        if ($giorniPassati > 0) {
            $passati = [];
            for ($i = $giorniPassati; $i >= 1; $i--) {
                $d = $oggi->copy()->subDays($i);
                $passati[] = $d->isoFormat('ddd') . ' ' . $d->toDateString();
            }
            $righe[] = 'Passati: ' . implode(', ', $passati) . '.';
        }

        if ($giorniFuturi > 0) {
            $futuri = [];
            for ($i = 1; $i <= $giorniFuturi; $i++) {
                $d = $oggi->copy()->addDays($i);
                $futuri[] = $d->isoFormat('ddd') . ' ' . $d->toDateString();
            }
            $righe[] = 'Prossimi: ' . implode(', ', $futuri) . '.';
        }

        return implode("\n", $righe);
    }
}
