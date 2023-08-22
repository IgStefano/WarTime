<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent as Belligerent;
use DateTimeInterface;

abstract class Leader
{
    private string $name;
    private DateTimeInterface $dateOfBirth;
    private string $description;

    private Belligerent $belligerent;
}
