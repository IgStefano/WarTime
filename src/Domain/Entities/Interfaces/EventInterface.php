<?php

declare(strict_types=1);

namespace App\Domain\Entities\Interfaces;

use App\Domain\Entities\Leader;

interface EventInterface extends TemplateInterface
{
    public function getEventDates(): array;
}
