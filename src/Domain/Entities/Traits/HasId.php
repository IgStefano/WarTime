<?php

declare(strict_types=1);

namespace App\Domain\Entities\Traits;

trait HasId
{
    protected int $id;

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getId(): int
    {
        return $this->id;
    }

    protected function __construct(int $id)
    {
        $this->id = $id;
    }
}
