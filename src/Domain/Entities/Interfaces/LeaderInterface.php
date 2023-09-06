<?php

declare(strict_types=1);

namespace App\Domain\Entities\Interfaces;

use App\Domain\Entities\Belligerent;
use DateTimeInterface;

interface LeaderInterface extends TemplateInterface
{
    public function getBelligerent(): Belligerent;
    public function setBelligerent(Belligerent $Belligerent): void;

    public function getDateOfBirth(): DateTimeInterface | null;
    public function getDateOfDeath(): DateTimeInterface | null;

    public function setStatus(string $status): void;
    public function getStatus(): string;
}
