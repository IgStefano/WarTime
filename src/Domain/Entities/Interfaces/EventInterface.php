<?php

declare(strict_types=1);

namespace App\Domain\Entities\Interfaces;

interface EventInterface extends TemplateInterface
{
    public function getEventDates(): array;
}
