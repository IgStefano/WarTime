<?php

declare(strict_types=1);

namespace App\Domain\Enums;

use App\Services\Validation;

enum PoliticalEvents: string
{
    case InternalAffairs = 'internal_affairs';
    case ExternalAffairs = 'external_affairs';
    case Surrender = 'surrender';
    case Resistance = 'resistance';

    public function validatePoliticalEvents(string $type)
    {
        $options = [];
        foreach (PoliticalEvents::cases() as $event) {
            $options[] = $event->name;
        }

        return match ($type) {
            PoliticalEvents::InternalAffairs => true,
            PoliticalEvents::ExternalAffairs => true,
            PoliticalEvents::Resistance => true,
            PoliticalEvents::Surrender => true,
            default => Validation::getInstance()->validationError(type: 'political event', expectedChoices: $options, receivedChoice: $type)
        };
    }
}
