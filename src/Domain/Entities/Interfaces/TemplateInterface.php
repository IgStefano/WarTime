<?php

declare(strict_types=1);

namespace App\Domain\Entities\Interfaces;



interface TemplateInterface
{
    public function setId(int $id): void;
    public function getId(): int;

    public function setName(string $name): void;
    public function getName(): string;

    public function setDescription(string $description): void;
    public function getDescription(): string;
}
