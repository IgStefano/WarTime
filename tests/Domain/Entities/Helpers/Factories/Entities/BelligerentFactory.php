<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entities\Helpers\Factories\Entities;

use App\Domain\Entities\Belligerent;

class BelligerentFactory extends Belligerent
{
    protected $militaryLeaders = [];
    protected $relations = [];
    protected $id = 1;
    protected $name = 'Belligerent test name';
    protected $description = 'Belligerent test description';

    public function __construct()
    {
    }

    public function returnThis()
    {
        return $this;
    }
};
