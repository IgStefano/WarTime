<?php

declare(strict_types=1);

use App\Domain\Entities\Belligerent;
use PHPUnit\Framework\TestCase;

final class BelligerentTest extends TestCase
{
    protected $mockLeader;
    protected $anonymous;

    protected function setUp(): void
    {
        $militaryLeaders = [];
        $relations = [];
        $id = 1;
        $name = 'Belligerent test name';
        $description = 'Belligerent test description';

        $this->anonymous = new class($militaryLeaders, $relations, $id, $name, $description) extends Belligerent
        {
            public function returnThis()
            {
                return $this;
            }
        };
    }

    public function testBelligerentCreation(): void
    {
        $this->assertInstanceOf(Belligerent::class, $this->anonymous->returnThis());
    }
}
