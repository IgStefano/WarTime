<?php

declare(strict_types=1);

namespace App\Domain\Models\Enums;

use Exception;

enum PoliticalSystem: string
{
    case Democratic = 'Democratic';
    case Authoritarian = 'Authoritarian';
    case Monarchy = 'Monarchy';

    public function canHoldElection(): bool
    {
        return match ($this) {
            PoliticalSystem::Authoritarian, PoliticalSystem::Monarchy => false,
            PoliticalSystem::Democratic => true
        };
    }

    public function validatePoliticalSystem(string $system)
    {
        return match ($system) {
            'Democratic' => true,
            'Authoritarian' => true,
            'Monarchy' => true,
            default => throw new Exception("Invalid political system used. Political system must be either 'Democratic', 'Authoritarian', or 'Monarchy', " . $system . "received.")
        };
    }
}
