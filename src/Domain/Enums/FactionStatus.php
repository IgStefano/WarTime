<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Services\Validation;

enum FactionStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function validateFactionStatus(string $status)
    {
        $options = [];
        foreach (FactionStatus::cases() as $status) {
            $options[] = $status->name;
        }

        return match ($status) {
            FactionStatus::Active => true,
            FactionStatus::Inactive => true,
            default => Validation::getInstance()->validationError(type: 'faction status', expectedChoices: $options, receivedChoice: $status)
        };
    }
}
