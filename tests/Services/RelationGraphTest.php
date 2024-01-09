<?php

declare(strict_types=1);

use App\Services\RelationGraph;
use App\Tests\Helpers\Factories\Entities\BelligerentFactory;
use PHPUnit\Framework\TestCase;

final class RelationGraphTest extends TestCase
{
    protected BelligerentFactory $mockBelligerentSource;
    protected BelligerentFactory $mockBelligerentTarget;

    protected function setUp(): void
    {
        $relationGraph = new RelationGraph();
        $this->mockBelligerentSource = new BelligerentFactory(relationGraph: $relationGraph);
        $this->mockBelligerentTarget = new BelligerentFactory(id: 2, relationGraph: $relationGraph);
    }

    public function testRelations(): void
    {
        $target = $this->mockBelligerentTarget;
        $source = $this->mockBelligerentSource;
        $this->assertEquals($source->relationGraph->findRelation($target, $source), null);
        $source->relationGraph->alterRelation($source, 'at_war', $target);
        $this->assertEquals($source->relationGraph->findRelation($target, $source), 'at_war');
        $this->assertEquals($target->relationGraph->findRelation($source, $target), 'at_war');
    }

    public function testGetRelations(): void
    {
        $target = $this->mockBelligerentTarget;
        $source = $this->mockBelligerentSource;
        $source->relationGraph->alterRelation($source, 'at_war', $target);

        $this->assertIsArray($source->relationGraph->getRelations($target));
    }
}
