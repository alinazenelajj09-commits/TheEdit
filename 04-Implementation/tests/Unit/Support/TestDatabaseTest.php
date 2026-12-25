<?php

declare(strict_types=1);

namespace theedit\tests\Unit\Support;

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use theedit\tests\Support\TestDatabase;

/** Protects the real data: the suite empties its database, so the name is checked first. */
final class TestDatabaseTest extends TestCase
{
    #[TestWith(['the_edit'])]
    #[TestWith(['the_edit_test_copy'])]
    #[TestWith(['_test'])]
    #[TestWith(['the_edit`; DROP DATABASE mysql; -- _test'])]
    public function testOnlyADatabaseNamedForTestsIsAccepted(string $name): void
    {
        $this->expectException(RuntimeException::class);

        TestDatabase::requireTestName($name);
    }
}
