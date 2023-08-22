<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent;
use DateTimeInterface;

abstract class Event
{
    private string $name;
    private string $description;
    private DateTimeInterface $startDate;
    private DateTimeInterface $endDate;

    private Belligerent $belligerent;
}
