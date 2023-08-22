<?php

declare(strict_types=1);

abstract class Template
{
    private string $name;
    private string $description;

    protected function __construct(string $name, string $description)
    {
        $this->name = $name;
        $this->description = $description;
    }
}
