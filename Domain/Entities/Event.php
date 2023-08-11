<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent as Belligerent;
use DateTime;

abstract class Event
{
    private string $name;
    private string $description;
    private DateTime $startDate;
    private DateTime $endDate;

    private Belligerent $belligerent;
}
