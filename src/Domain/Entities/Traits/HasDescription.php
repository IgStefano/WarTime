<?php

declare(strict_types=1);

trait HasDescription
{
    private string $description;

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    protected function __construct(string $description)
    {
        $this->description = $description;
    }
}
