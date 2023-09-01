<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent;
use DateTimeInterface;
use App\Domain\Entities\Traits\HasDescription;
use App\Domain\Entities\Traits\HasId;
use App\Domain\Entities\Traits\HasName;
use DateTime;

abstract class Leader
{
    use HasId;
    use HasName;
    use HasDescription;

    private DateTimeInterface $dateOfBirth;
    private Belligerent $belligerent;

    public function __construct(Belligerent $belligerent, int $id, string $name, string $description, DateTimeInterface $dateOfBirth = new DateTime())
    {
        $this->setId($id);
        $this->setName($name);
        $this->setDescription($description);

        $this->dateOfBirth = $dateOfBirth;
        $this->belligerent = $belligerent;
    }
}
