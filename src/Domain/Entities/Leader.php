<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent as Belligerent;
use DateTimeInterface;
use HasId;
use HasName;
use HasDescription;

abstract class Leader
{
    use HasId;
    use HasName;
    use HasDescription;

    private DateTimeInterface $dateOfBirth;
    private Belligerent $belligerent;

    public function __construct(DateTimeInterface $dateOfBirth = null, Belligerent $belligerent, int $id, string $name, string $description)
    {
        $this->setId($id);
        $this->setName($name);
        $this->setDescription($description);

        $this->dateOfBirth = $dateOfBirth;
        $this->belligerent = $belligerent;
    }
}
