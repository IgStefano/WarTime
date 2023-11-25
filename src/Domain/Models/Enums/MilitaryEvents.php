<?php

declare(strict_types=1);

namespace App\Domain\Models\Enums;

use Exception;

enum MilitaryEvents: string
{
    case DeclareWar = 'DeclareWar';
    case Bombing = 'Bombing';
    case Annex = 'Annex';
    case Occupy = 'Occupy';
    case Resistance = 'Resistance';
    case Battle = 'Battle';

    public function validateMilitaryEvents(string $type, ?string $battleType = '')
    {
        return match ($type) {
            'DeclareWar' => true,
            'Bombing' => true,
            'Annex' => true,
            'Occupy' => true,
            'Resistance' => true,
            'Battle' => true,
            default => throw new Exception("Invalid type of military event used. Military event must be either 'DeclareWar', 'Bombing', 'Annex', 'Occupy', 'Resistance', or 'Battle', " . $type . "received.")
        };
    }

    private function declareWar() {}
    private function bombing() {}
    private function annex() {}
    private function occupy() {}
    private function resistance() {}
    private function battle() {}
}
