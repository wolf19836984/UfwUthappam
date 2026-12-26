<?php
/**
 * Tests for UfwUthappam
 */

use PHPUnit\Framework\TestCase;
use Ufwuthappam\Ufwuthappam;

class UfwuthappamTest extends TestCase {
    private Ufwuthappam $instance;

    protected function setUp(): void {
        $this->instance = new Ufwuthappam(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ufwuthappam::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
