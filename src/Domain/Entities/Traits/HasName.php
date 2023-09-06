<?php

declare(strict_types=1);

namespace App\Domain\Entities\Traits;

trait HasName
{
    protected string $name;

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    protected function __construct(string $name)
    {
        $this->name = $name;
    }
}
