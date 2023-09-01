<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entities\Helpers\Factories\Entities;

use App\Domain\Entities\Leader;

class LeaderFactory extends Leader
{
    protected $mockBelligerent;
    protected $id = 1;
    protected $name = 'Leader test name';
    protected $description = 'Leader test description';

    public function __construct()
    {
        $this->mockBelligerent = new BelligerentFactory();
    }

    public function returnThis()
    {
        return $this;
    }
};
