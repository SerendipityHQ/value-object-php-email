<?php

declare(strict_types=1);

/*
 * This file is part of the Serendipity HQ Email Value Object.
 *
 * Copyright (c) Adamo Aerendir Crespi <aerendir@serendipityhq.com>.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace SerendipityHQ\ValueObject\Email\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SerendipityHQ\ValueObject\Email\Email;
use SerendipityHQ\ValueObject\Email\Exception\InvalidEmailException;

final class EmailTest extends TestCase
{
    public function testItIsInLowercaseAndWithoutTheSurroundingSpaces(): void
    {
        $email = new Email("  Foo@Example.COM \n");

        $this->assertSame('foo@example.com', $email->toString());
        $this->assertSame('foo@example.com', (string) $email);
    }

    #[DataProvider('provideWhatIsNotAnEmail')]
    public function testItRefusesWhatIsNotAnEmail(string $value): void
    {
        $this->expectException(InvalidEmailException::class);
        $this->expectExceptionMessage(\sprintf('The value "%s" is not an email.', $value));

        new Email($value);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideWhatIsNotAnEmail(): iterable
    {
        yield 'nothing' => [''];
        yield 'no at sign' => ['Foo'];
        yield 'no domain' => ['foo@'];
        yield 'nothing before the at sign' => ['@example.com'];
    }

    public function testItEqualsTheSameEmailWrittenInAnotherWay(): void
    {
        $this->assertTrue((new Email('foo@example.com'))->equals(new Email(' FOO@example.com ')));
    }

    public function testItDoesNotEqualAnotherEmail(): void
    {
        $this->assertFalse((new Email('foo@example.com'))->equals(new Email('bar@example.com')));
    }
}
