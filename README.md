<p align="center">
    <a href="http://www.serendipityhq.com" target="_blank">
        <img style="max-width: 350px" src="http://www.serendipityhq.com/assets/open-source-projects/Logo-SerendipityHQ-Icon-Text-Purple.png">
    </a>
</p>

<h1 align="center">Serendipity HQ Email Value Object</h1>
<p align="center">An email address as a value object: always valid, trimmed and in lowercase.</p>
<p align="center">
    <a href="https://github.com/SerendipityHQ/value-object-php-email/releases"><img src="https://img.shields.io/packagist/v/serendipity_hq/value-object-php-email.svg?style=flat-square"></a>
    <a href="https://opensource.org/licenses/MIT"><img src="https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square"></a>
    <a href="https://github.com/SerendipityHQ/value-object-php-email/releases"><img src="https://img.shields.io/packagist/php-v/serendipity_hq/value-object-php-email?color=%238892BF&style=flat-square&logo=php" /></a>
</p>
<p>
    Supports:
    <a title="Supports Doctrine DBAL ^4.0" href="https://github.com/SerendipityHQ/value-object-php-email/actions?query=branch%3Amaster"><img title="Supports Doctrine DBAL ^4.0" src="https://img.shields.io/badge/Doctrine_DBAL-%5E4.0-FC6A31?style=flat-square&logo=doctrine" /></a>
</p>

## Current Status

[![Maintainability Rating](https://sonarcloud.io/api/project_badges/measure?project=SerendipityHQ_value-object-php-email&metric=sqale_rating)](https://sonarcloud.io/dashboard?id=SerendipityHQ_value-object-php-email)
[![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=SerendipityHQ_value-object-php-email&metric=alert_status)](https://sonarcloud.io/dashboard?id=SerendipityHQ_value-object-php-email)
[![Reliability Rating](https://sonarcloud.io/api/project_badges/measure?project=SerendipityHQ_value-object-php-email&metric=reliability_rating)](https://sonarcloud.io/dashboard?id=SerendipityHQ_value-object-php-email)
[![Security Rating](https://sonarcloud.io/api/project_badges/measure?project=SerendipityHQ_value-object-php-email&metric=security_rating)](https://sonarcloud.io/dashboard?id=SerendipityHQ_value-object-php-email)
[![Technical Debt](https://sonarcloud.io/api/project_badges/measure?project=SerendipityHQ_value-object-php-email&metric=sqale_index)](https://sonarcloud.io/dashboard?id=SerendipityHQ_value-object-php-email)
[![Vulnerabilities](https://sonarcloud.io/api/project_badges/measure?project=SerendipityHQ_value-object-php-email&metric=vulnerabilities)](https://sonarcloud.io/dashboard?id=SerendipityHQ_value-object-php-email)

[![PHPStan](https://github.com/SerendipityHQ/value-object-php-email/workflows/PHPStan/badge.svg)](https://github.com/SerendipityHQ/value-object-php-email/actions?query=branch%3Amaster)
[![PSalm](https://github.com/SerendipityHQ/value-object-php-email/workflows/PSalm/badge.svg)](https://github.com/SerendipityHQ/value-object-php-email/actions?query=branch%3Amaster)
[![PHPUnit](https://github.com/SerendipityHQ/value-object-php-email/workflows/PHPunit/badge.svg)](https://github.com/SerendipityHQ/value-object-php-email/actions?query=branch%3Amaster)
[![Composer](https://github.com/SerendipityHQ/value-object-php-email/workflows/Composer/badge.svg)](https://github.com/SerendipityHQ/value-object-php-email/actions?query=branch%3Amaster)
[![PHP CS Fixer](https://github.com/SerendipityHQ/value-object-php-email/workflows/PHP%20CS%20Fixer/badge.svg)](https://github.com/SerendipityHQ/value-object-php-email/actions?query=branch%3Amaster)
[![Rector](https://github.com/SerendipityHQ/value-object-php-email/workflows/Rector/badge.svg)](https://github.com/SerendipityHQ/value-object-php-email/actions?query=branch%3Amaster)


[![codecov](https://codecov.io/gh/SerendipityHQ/value-object-php-email/branch/master/graph/badge.svg?token=W9FH392F73)](https://codecov.io/gh/SerendipityHQ/value-object-php-email)

[![CodeCov SunBurst](https://codecov.io/gh/SerendipityHQ/value-object-php-email/branch/master/graphs/sunburst.svg)](https://codecov.io/gh/SerendipityHQ/value-object-php-email)
[![CodeCov Tree](https://codecov.io/gh/SerendipityHQ/value-object-php-email/branch/master/graphs/tree.svg)](https://codecov.io/gh/SerendipityHQ/value-object-php-email)
[![CodeCov I Cicle](https://codecov.io/gh/SerendipityHQ/value-object-php-email/branch/master/graphs/icicle.svg)](https://codecov.io/gh/SerendipityHQ/value-object-php-email)

<hr />
<h3 align="center">
    <b>Do you like this library?</b><br />
    <b><a href="#js-repo-pjax-container">LEAVE A &#9733;</a></b>
</h3>
<p align="center">
    or run<br />
    <code>composer global require symfony/thanks && composer thanks</code><br />
    to say thank you to all libraries you use in your current project, this included!
</p>
<hr />

## How to use it

```php
use SerendipityHQ\ValueObject\Email\Email;

$email = new Email('  Foo@Example.COM ');

$email->toString();                              // "foo@example.com"
(string) $email;                                 // "foo@example.com", as it is `Stringable`
$email->equals(new Email('foo@example.com'));    // true: two ways of writing the same email are the same email
```

An `Email` is always valid: the constructor trims the value, puts it in lowercase and throws an `InvalidEmailException` when the result is not an email. It says that the value has the form of an email, not that the address exists.

### Store it with Doctrine

`EmailType` stores an `Email` as a string and reads it back as an `Email`. It needs `doctrine/dbal` ^4.0.

Register it, for example in the `doctrine.dbal.types` configuration of Symfony:

```yaml
doctrine:
    dbal:
        types:
            email: SerendipityHQ\ValueObject\Email\Bridge\Doctrine\EmailType
```

Then map a property with it:

```php
#[ORM\Column(type: EmailType::NAME)]
private Email $email;
```

It also takes a string, normalised as an `Email` is, so the criteria of `findBy()` find the email however it is written. A parameter of a query written by hand takes it only when `setParameter()` names the type.

## Install Serendipity HQ Email Value Object via Composer

    $ composer require serendipity_hq/value-object-php-email

This library follows the http://semver.org/ versioning conventions.

<hr />
<h3 align="center">
    <b>Do you like this library?</b><br />
    <b><a href="#js-repo-pjax-container">LEAVE A &#9733;</a></b>
</h3>
<p align="center">
    or run<br />
    <code>composer global require symfony/thanks && composer thanks</code><br />
    to say thank you to all libraries you use in your current project, this included!
</p>
<hr />
