<?php

declare(strict_types=1);

namespace App\Tests\Helpers\Factories\Entities;

use App\Domain\Entities\Event;
use DateTime;

class EventFactory extends Event
{

    public function __construct()
    {
        parent::__construct(startDate: new DateTime('1939-09-01'), endDate: new DateTime('1945-09-02'), belligerentId: (new BelligerentFactory())->getId(), name: 'Event test name', id: 1, description: 'Event test description');
    }

    public function returnThis()
    {
        return $this;
    }
};
