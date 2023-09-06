<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entities\Helpers\Factories\Entities;

use App\Domain\Entities\Event;
use DateTime;

class EventFactory extends Event
{

    public function __construct()
    {
        $this->id = 1;
        $this->name = 'Event test name';
        $this->description = 'Event test description';
        $this->belligerent = new BelligerentFactory();
        $this->startDate = new DateTime('1939-09-01');
        $this->endDate = new DateTime('1945-09-02');
    }

    public function returnThis()
    {
        return $this;
    }
};
