<?php

declare(strict_types=1);

namespace Uiskz\Transfer\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Uiskz\Transfer\CancellationTerms;

final class CancellationTermsTest extends TestCase
{
    public function testFreeCancellation(): void
    {
        $until = new DateTimeImmutable('2030-01-09 18:00');

        $terms = new CancellationTerms(true, penalty: 0.0, currency: 'KZT', freeUntil: $until);

        $this->assertTrue($terms->isFree());
        $this->assertSame($until, $terms->freeUntil);
    }

    public function testWithPenaltyIsNotFree(): void
    {
        $terms = new CancellationTerms(true, penalty: 5000.0, currency: 'KZT');

        $this->assertTrue($terms->cancellable);
        $this->assertFalse($terms->isFree());
    }

    public function testUnknownPenaltyIsNotFree(): void
    {
        $this->assertFalse((new CancellationTerms(true))->isFree());
    }

    public function testNotCancellable(): void
    {
        $terms = new CancellationTerms(false, 'It is impossible to cancel an unpaid trip', 0.0, 'KZT');

        $this->assertFalse($terms->cancellable);
        $this->assertFalse($terms->isFree());
        $this->assertSame('It is impossible to cancel an unpaid trip', $terms->reason);
    }

    public function testPenaltyNeedsCurrency(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new CancellationTerms(true, penalty: 100.0);
    }
}