<?php
/**
 * Tests for BlockPredictor
 */

use PHPUnit\Framework\TestCase;
use Blockpredictor\Blockpredictor;

class BlockpredictorTest extends TestCase {
    private Blockpredictor $instance;

    protected function setUp(): void {
        $this->instance = new Blockpredictor(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blockpredictor::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
