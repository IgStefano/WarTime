<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\Entities\Belligerent;
use App\Domain\Entities\Interfaces\LeaderInterface;
use DateTimeInterface;
use App\Domain\Entities\Traits\HasDescription;
use App\Domain\Entities\Traits\HasId;
use App\Domain\Entities\Traits\HasName;
use App\Domain\Entities\Traits\IsMilitaryLeader;
use App\Domain\Entities\Traits\IsPoliticalLeader;
use Error;

class Leader implements LeaderInterface
{
    use HasId;
    use HasName;
    use HasDescription;
    use IsMilitaryLeader;
    use IsPoliticalLeader;

    protected DateTimeInterface | null $dateOfBirth;
    protected DateTimeInterface | null $dateOfDeath;

    protected string $status = 'inactive';
    protected Belligerent $belligerent;

    protected function validateStatus(string $status)
    {
        return match ($status) {
            'inactive' => true,
            'active' => true,
            default => throw new Error("Invalid status used. Relation status must be either 'inactive' or 'active', " . $status . "received.")
        };
    }

    public function setStatus(string $status): void
    {
        $this->validateStatus($status) && $this->status = $status;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getDateOfBirth(): DateTimeInterface
    {
        return $this->dateOfBirth;
    }

    public function getDateOfDeath(): DateTimeInterface
    {
        return $this->dateOfDeath;
    }

    public function setDateOfBirth(DateTimeInterface $date): void
    {
        if ($this->dateOfBirth === NULL) {
            $this->dateOfBirth = $date;
            return;
        }
        throw new Error("Cannot overwrite date of birth for the selected leader: " . $this->getName());
    }

    public function setDateOfDeath(DateTimeInterface $date): void
    {
        if ($this->dateOfDeath === null) {
            $this->dateOfDeath = $date;
            return;
        }
        throw new Error("Cannot overwrite date of death for the selected leader: " . $this->getName());
    }

    public function getBelligerent(): Belligerent
    {
        return $this->belligerent;
    }

    public function __construct(Belligerent $belligerent, int $id, string $name, string $description, string $status, DateTimeInterface $dateOfBirth = null, DateTimeInterface $dateOfDeath = null, string $rank = '', string $politicalOffice = '')
    {
        $this->setId($id);
        $this->setName($name);
        $this->setDescription($description);

        $this->setRank($rank);
        $this->setPoliticalOffice($politicalOffice);

        $this->validateStatus($status) && $this->status = $status;
        $this->dateOfBirth = $dateOfBirth;
        $this->dateOfDeath = $dateOfDeath;
        $this->belligerent = $belligerent;
    }
}
