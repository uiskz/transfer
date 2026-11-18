<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\Tests\Support\Fixtures;
use Uiskz\Transfer\TransferSearchResponse;

final class TransferSearchResponseTest extends TestCase
{
    public function testGetOption(): void
    {
        $comfort = Fixtures::option('comfort');
        $response = new TransferSearchResponse(Fixtures::option('economy'), $comfort);

        $this->assertSame($comfort, $response->getOption('comfort'));
        $this->assertNull($response->getOption('unknown'));
    }

    public function testKeepsOrder(): void
    {
        $response = new TransferSearchResponse(Fixtures::option('b'), Fixtures::option('a'), Fixtures::option('c'));

        $this->assertSame(['b', 'a', 'c'], array_map(static fn($o) => $o->id, $response->options));
    }

    public function testIsEmpty(): void
    {
        $this->assertTrue((new TransferSearchResponse())->isEmpty());
        $this->assertFalse((new TransferSearchResponse(Fixtures::option()))->isEmpty());
    }
}