<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Event;
use App\Domain\Enums\PoliticalEvents;
use App\Domain\Models\Interfaces\PoliticalEventInterface;
use DateTimeInterface;
use Exception;

class PoliticalEvent extends Event implements PoliticalEventInterface
{
    private string $type = '';

    public function __construct(string $type, DateTimeInterface $startDate, Belligerent $belligerent, int $id, string $name, string $description, DateTimeInterface $endDate = null)
    {
        parent::__construct($startDate, $belligerent->getId(), $id, $name, $description, $endDate = null);

        if ((new PoliticalEvents())->validatePoliticalEvents($type)) {
            $this->type = $type;
        }
    }

    public function internalAffairs(Country $country, string $type): void
    {
    }

    public function externalAffairs(Belligerent $source, Belligerent $target): void
    {
    }

    public function surrender(Country $country): void
    {
    }

    public function resistance(Belligerent $faction): void
    {
    }
}
