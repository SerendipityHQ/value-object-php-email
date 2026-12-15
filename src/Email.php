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

namespace SerendipityHQ\ValueObject\Email;

use SerendipityHQ\ValueObject\Email\Exception\InvalidEmailException;

/**
 * An email, without the surrounding spaces and in lowercase: two ways of writing the same email are the same email.
 *
 * It has the form of an email. Whether the address exists, and receives, is not known here.
 */
final readonly class Email implements \Stringable
{
    private string $email;

    public function __construct(string $email)
    {
        $normalized = strtolower(trim($email));

        if (false === filter_var($normalized, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException($email);
        }

        $this->email = $normalized;
    }

    #[\Override]
    public function __toString(): string
    {
        return $this->toString();
    }

    public function equals(self $other): bool
    {
        return $this->email === $other->email;
    }

    public function toString(): string
    {
        return $this->email;
    }
}
