<?php

declare(strict_types=1);

namespace App\Domain\Models\Enums;

use App\Domain\Services\Validation;

enum PoliticalSystem: string
{
    case Democratic = 'democratic';
    case Authoritarian = 'authoritarian';
    case Monarchy = 'monarchy';

    public function canHoldElection(): bool
    {
        return match ($this) {
            PoliticalSystem::Authoritarian, PoliticalSystem::Monarchy => false,
            PoliticalSystem::Democratic => true
        };
    }

    public function validatePoliticalSystem(string $system)
    {
        $options = [];
        foreach (PoliticalSystem::cases() as $system) {
            $options[] = $system->name;
        }

        return match ($system) {
            PoliticalSystem::Democratic => true,
            PoliticalSystem::Authoritarian => true,
            PoliticalSystem::Monarchy => true,
            default => Validation::getInstance()->validationError(type: 'political system', expectedChoices: $options, receivedChoice: $system)
        };
    }
}
