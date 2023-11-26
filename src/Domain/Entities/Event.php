<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Interfaces\EventInterface;
use DateTimeInterface;
use App\Domain\Entities\Traits\HasDescription;
use App\Domain\Entities\Traits\HasId;
use App\Domain\Entities\Traits\HasName;

abstract class Event implements EventInterface
{
    use HasId;
    use HasName;
    use HasDescription;

    protected DateTimeInterface $startDate;
    protected DateTimeInterface | null $endDate;

    protected int $belligerentId;

    public function getEventDates(): array
    {
        $dates = [];
        $dates['startDate'] = $this->startDate;
        $this->endDate && $dates['endDate'] = $this->endDate;
        return $dates;
    }

    public function __construct(DateTimeInterface $startDate, int $belligerentId, int $id, string $name, string $description, DateTimeInterface $endDate = null)
    {
        $this->setId($id);
        $this->setName($name);
        $this->setDescription($description);

        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->belligerentId = $belligerentId;
    }
}
