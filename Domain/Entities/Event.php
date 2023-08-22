<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent;
use DateTimeInterface;
use Template;

abstract class Event extends Template
{
    private DateTimeInterface $startDate;
    private DateTimeInterface $endDate;

    private Belligerent $belligerent;

    public function __construct(DateTimeInterface $startDate, DateTimeInterface $endDate = null, Belligerent $belligerent)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->belligerent = $belligerent;
    }
}
