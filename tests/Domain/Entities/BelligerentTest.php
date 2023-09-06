<?php

declare(strict_types=1);

use App\Domain\Entities\Belligerent;
use App\Tests\Domain\Entities\Helpers\Factories\Entities\BelligerentFactory;
use App\Tests\Domain\Entities\Helpers\Factories\Entities\LeaderFactory;
use PHPUnit\Framework\TestCase;

final class BelligerentTest extends TestCase
{
    protected BelligerentFactory $mockBelligerent;

    protected function setUp(): void
    {
        $this->mockBelligerent = new BelligerentFactory();
    }

    public function testBelligerentCreation(): void
    {
        $this->assertInstanceOf(Belligerent::class, $this->mockBelligerent->returnThis());
    }

    public function testGetMilitaryLeaders(): void
    {
        $this->assertIsArray($this->mockBelligerent->getMilitaryLeaders());
    }

    public function testGetRelations(): void
    {
        $this->assertIsArray($this->mockBelligerent->getRelations());
    }

    public function testManageMilitaryLeaders(): void
    {
        $militaryLeader = new LeaderFactory();

        $this->assertEquals([], $this->mockBelligerent->getMilitaryLeaders());

        $this->mockBelligerent->addMilitaryLeader($militaryLeader);
        $this->assertEquals([$militaryLeader->getId() => $militaryLeader], $this->mockBelligerent->getMilitaryLeaders());

        $this->mockBelligerent->removeMilitaryLeader($militaryLeader);
        $this->assertEquals([], $this->mockBelligerent->getMilitaryLeaders());
    }

    public function testExceptionOnGetPoliticalLeader(): void
    {
        $this->expectExceptionMessage("A political leader needs to be set before this function is called");
        $this->mockBelligerent->getPoliticalLeader();
    }

    public function testManagePoliticalLeader(): void
    {
        $politicalLeader = new LeaderFactory();

        $this->mockBelligerent->setPoliticalLeader($politicalLeader);
        $this->assertEquals($this->mockBelligerent->getPoliticalLeader(), $this->mockBelligerent->getPoliticalLeader());
    }
}
