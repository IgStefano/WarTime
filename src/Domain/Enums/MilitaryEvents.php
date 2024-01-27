<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Services\Validation;

enum MilitaryEvents: string
{
    case DeclareWar = 'declare_war';
    case Annex = 'annex';
    case Occupy = 'occupy';
    case Resistance = 'resistance';
    case Battle = 'battle';

    public function validateMilitaryEvents(string $type)
    {
        $options = [];
        foreach (MilitaryEvents::cases() as $event) {
            $options[] = $event->name;
        }

        return match ($type) {
            MilitaryEvents::DeclareWar => true,
            MilitaryEvents::Annex => true,
            MilitaryEvents::Occupy => true,
            MilitaryEvents::Resistance => true,
            MilitaryEvents::Battle => true,
            default => Validation::getInstance()->validationError(type: 'military event', expectedChoices: $options, receivedChoice: $type)
        };
    }
}
