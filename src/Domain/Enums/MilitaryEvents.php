<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Domain\Entities\Belligerent;
use App\Services\Validation;

enum MilitaryEvents: string
{
    case DeclareWar = 'declare_war';
    case Bombing = 'bombing';
    case Annex = 'annex';
    case Occupy = 'occupy';
    case Resistance = 'resistance';
    case Battle = 'battle';

    public function validateMilitaryEvents(string $type, ?string $battleType = '')
    {
        $options = [];
        foreach (MilitaryEvents::cases() as $event) {
            $options[] = $event->name;
        }

        return match ($type) {
            MilitaryEvents::DeclareWar => true,
            MilitaryEvents::Bombing => true,
            MilitaryEvents::Annex => true,
            MilitaryEvents::Occupy => true,
            MilitaryEvents::Resistance => true,
            MilitaryEvents::Battle => true,
            default => Validation::getInstance()->validationError(type: 'military event', expectedChoices: $options, receivedChoice: $type)
        };
    }

    /** 
     * @param Belligerent[] $source 
     * @param Belligerent[] $target
     */
    private function declareWar(array $source, array $target)
    {
        foreach ($source as $source) {
            foreach ($target as $target) {
                $source->relationGraph->alterRelation(source: $source, status: 'at_war', target: $target);
            }
        }
    }
    private function bombing()
    {
    }
    private function annex()
    {
    }
    private function occupy()
    {
    }
    private function resistance()
    {
    }
    private function battle()
    {
    }
}
