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

namespace SerendipityHQ\ValueObject\Email\Bridge\Doctrine;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\InvalidType;
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
use Doctrine\DBAL\Types\StringType;
use SerendipityHQ\ValueObject\Email\Email;
use SerendipityHQ\ValueObject\Email\Exception\InvalidEmailException;

/**
 * Stores an Email as a string, and reads it back as an Email.
 *
 * It takes an Email or a string: a string is normalised as an Email is, so it can be used in the criteria of
 * `findBy()`. A parameter of a query written by hand takes it only when `setParameter()` names the type.
 *
 * Register it with the name in NAME, for example in the `doctrine.dbal.types` configuration of Symfony.
 */
final class EmailType extends StringType
{
    public const NAME = 'email';

    #[\Override]
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        if ($value instanceof Email) {
            return $value->toString();
        }

        if ( ! \is_string($value)) {
            throw InvalidType::new($value, self::NAME, ['null', 'string', Email::class]);
        }

        try {
            return (new Email($value))->toString();
        } catch (InvalidEmailException $invalidEmailException) {
            throw ValueNotConvertible::new($value, self::NAME, $invalidEmailException->getMessage(), $invalidEmailException);
        }
    }

    #[\Override]
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?Email
    {
        if (null === $value || $value instanceof Email) {
            return $value;
        }

        if ( ! \is_string($value)) {
            throw InvalidType::new($value, self::NAME, ['null', 'string']);
        }

        try {
            return new Email($value);
        } catch (InvalidEmailException $invalidEmailException) {
            throw ValueNotConvertible::new($value, self::NAME, $invalidEmailException->getMessage(), $invalidEmailException);
        }
    }
}
