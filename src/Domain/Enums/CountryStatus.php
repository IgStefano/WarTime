<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Services\Validation;

enum CountryStatus: string
{
    case Active = 'active';
    case Occupied = 'occupied';
    case Inactive = 'inactive';

    public function validateCountryStatus(string $status)
    {
        $options = [];
        foreach (CountryStatus::cases() as $status) {
            $options[] = $status->name;
        }

        return match ($status) {
            CountryStatus::Active => true,
            CountryStatus::Occupied => true,
            CountryStatus::Inactive => true,
            default => Validation::getInstance()->validationError(type: 'country status', expectedChoices: $options, receivedChoice: $status)
        };
    }
}
