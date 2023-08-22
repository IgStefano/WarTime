<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent as Belligerent;
use DateTimeInterface;
use Template;

abstract class Leader extends Template
{
    private DateTimeInterface $dateOfBirth;
    private Belligerent $belligerent;

    public function __construct(DateTimeInterface $dateOfBirth = null, Belligerent $belligerent)
    {
        $this->dateOfBirth = $dateOfBirth;
        $this->belligerent = $belligerent;
    }
}
