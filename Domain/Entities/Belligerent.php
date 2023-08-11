<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Leader as Leader;

abstract class Belligerent
{
    private string $name;
    private string $description;

    private Leader $politicalLeader;
    /** @var Leader[] */
    private array $militaryLeaders;
}
