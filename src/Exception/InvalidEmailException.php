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

namespace SerendipityHQ\ValueObject\Email\Exception;

final class InvalidEmailException extends \InvalidArgumentException
{
    public function __construct(string $email)
    {
        parent::__construct(\sprintf('The value "%s" is not an email.', $email));
    }
}
