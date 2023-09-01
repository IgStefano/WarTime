<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent;
use DateTimeInterface;
use App\Domain\Entities\Traits\HasDescription;
use App\Domain\Entities\Traits\HasId;
use App\Domain\Entities\Traits\HasName;

abstract class Event
{
    use HasId;
    use HasName;
    use HasDescription;

    private DateTimeInterface $startDate;
    private DateTimeInterface | null $endDate;

    private Belligerent $belligerent;

    public function __construct(DateTimeInterface $startDate, Belligerent $belligerent, int $id, string $name, string $description, DateTimeInterface $endDate = null)
    {
        $this->setId($id);
        $this->setName($name);
        $this->setDescription($description);

        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->belligerent = $belligerent;
    }
}
