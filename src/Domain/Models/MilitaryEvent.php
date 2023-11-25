<?php

declare(strict_types=1);

namespace App\Domain\Models;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Event;
use App\Domain\Models\Enums\MilitaryEvents;
use DateTimeInterface;

class MilitaryEvent extends Event
{
    private string $type = '';

    public function __construct(string $type, DateTimeInterface $startDate, Belligerent $belligerent, int $id, string $name, string $description, DateTimeInterface $endDate = null)
    {
        parent::__construct($startDate, $belligerent, $id, $name, $description, $endDate = null);

        if ((new MilitaryEvents())->validateMilitaryEvents($type)) {
            $this->type = $type;
        }
    }
}
