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

namespace SerendipityHQ\ValueObject\Email\Tests\Bridge\Doctrine;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\InvalidType;
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
use PHPUnit\Framework\TestCase;
use SerendipityHQ\ValueObject\Email\Bridge\Doctrine\EmailType;
use SerendipityHQ\ValueObject\Email\Email;

final class EmailTypeTest extends TestCase
{
    public function testItStoresAnEmailAsItsString(): void
    {
        $this->assertSame('foo@example.com', $this->type()->convertToDatabaseValue(new Email('Foo@Example.com'), $this->platform()));
    }

    public function testItStoresAStringAsTheEmailItIs(): void
    {
        $this->assertSame('foo@example.com', $this->type()->convertToDatabaseValue(' Foo@Example.com ', $this->platform()));
    }

    public function testItStoresNothingAsNull(): void
    {
        $this->assertNull($this->type()->convertToDatabaseValue(null, $this->platform()));
    }

    public function testItRefusesToStoreAStringThatIsNotAnEmail(): void
    {
        $this->expectException(ValueNotConvertible::class);

        $this->type()->convertToDatabaseValue('Foo', $this->platform());
    }

    public function testItRefusesToStoreWhatIsNeitherAnEmailNorAString(): void
    {
        $this->expectException(InvalidType::class);

        $this->type()->convertToDatabaseValue(42, $this->platform());
    }

    public function testItReadsAStringAsAnEmail(): void
    {
        $email = $this->type()->convertToPHPValue('foo@example.com', $this->platform());

        $this->assertInstanceOf(Email::class, $email);
        $this->assertSame('foo@example.com', $email->toString());
    }

    public function testItReadsAnEmailAsItIs(): void
    {
        $email = new Email('foo@example.com');

        $this->assertSame($email, $this->type()->convertToPHPValue($email, $this->platform()));
    }

    public function testItReadsNullAsNothing(): void
    {
        $this->assertNull($this->type()->convertToPHPValue(null, $this->platform()));
    }

    public function testItRefusesToReadAStringThatIsNotAnEmail(): void
    {
        $this->expectException(ValueNotConvertible::class);

        $this->type()->convertToPHPValue('Foo', $this->platform());
    }

    public function testItRefusesToReadWhatIsNotAString(): void
    {
        $this->expectException(InvalidType::class);

        $this->type()->convertToPHPValue(42, $this->platform());
    }

    private function type(): EmailType
    {
        return new EmailType();
    }

    private function platform(): AbstractPlatform
    {
        return $this->createStub(AbstractPlatform::class);
    }
}
