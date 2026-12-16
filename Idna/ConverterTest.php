<?php

/**
 * League.Uri (https://uri.thephpleague.com)
 *
 * (c) Ignace Nyamagana Butera <nyamsprod@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace League\Uri\Idna;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Stringable;

#[CoversClass(Converter::class)]
final class ConverterTest extends TestCase
{
    #[DataProvider('invalidDomainProvider')]
    public function testToAsciiThrowsException(string $domain): void
    {
        self::assertNotEmpty(Converter::toAscii($domain)->errors());
    }

    /**
     * @return iterable<string,array{0:string}>
     */
    public static function invalidDomainProvider(): iterable
    {
        return [
            'invalid IDN domain' => ['a⒈com'],
            'invalid IDN domain full size' => ['％００.com'],
            'invalid character in host ' => ['to to.com'],
            'contains disallow character' => ['bébé.'.str_repeat('A', 70).'.'.str_repeat('A', 200)],
        ];
    }

    #[DataProvider('domainToAsciiProvider')]
    public function testDomainToAscii(string $domain, ValidationMode $mode, ?string $expected): void
    {
        $result = Converter::domainToAscii($domain, $mode);
        if (null === $expected) {
            self::assertTrue($result->hasErrors());

            return;
        }

        self::assertFalse($result->hasErrors());
        self::assertSame($expected, $result->domain());
    }

    /**
     * @return iterable<string, array{0:string, 1:ValidationMode, 2:?string}>
     */
    public static function domainToAsciiProvider(): iterable
    {
        yield 'ascii domain is lowercased' => ['ExAmPle.COM', ValidationMode::Lenient, 'example.com'];
        yield 'unicode domain' => ['bébé.be', ValidationMode::Lenient, 'xn--bb-bjab.be'];
        yield 'valid punycode label' => ['xn--bb-bjab.be', ValidationMode::Lenient, 'xn--bb-bjab.be'];
        yield 'invalid punycode label' => ['xn--zz', ValidationMode::Lenient, null];
        yield 'empty domain' => ['', ValidationMode::Lenient, null];
        yield 'invalid UTF-8' => ["a\xff", ValidationMode::Lenient, null];
        yield 'empty label is allowed' => ['a..b', ValidationMode::Lenient, 'a..b'];
        yield 'leading hyphen is allowed' => ['-a.com', ValidationMode::Lenient, '-a.com'];
        yield 'long label is allowed' => [str_repeat('a', 70).'.com', ValidationMode::Lenient, str_repeat('a', 70).'.com'];
        yield 'non STD3 code points are allowed' => ['a_b{c}.com', ValidationMode::Lenient, 'a_b{c}.com'];
        yield 'strict: empty label is rejected' => ['a..b', ValidationMode::Strict, null];
        yield 'strict: leading hyphen is rejected' => ['-a.com', ValidationMode::Strict, null];
        yield 'strict: long label is rejected' => [str_repeat('a', 70).'.com', ValidationMode::Strict, null];
        yield 'strict: non STD3 code points are rejected' => ['a_b.com', ValidationMode::Strict, null];
        yield 'strict: valid domain' => ['Bébé.BE', ValidationMode::Strict, 'xn--bb-bjab.be'];
    }

    public function testToUnicodeThrowsException(): void
    {
        self::assertNotEmpty(Converter::toUnicode('xn--a-ecp.ru')->errors());
    }

    #[DataProvider('toUnicodeProvider')]
    public function testToIDN(Stringable|string $domain, string $expectedDomain): void
    {
        self::assertSame($expectedDomain, Converter::toUnicode($domain)->domain());
    }

    /**
     * @return iterable<string,array{domain:Stringable|string, expectedDomain:string}>
     */
    public static function toUnicodeProvider(): iterable
    {
        return [
            'simple domain' => [
                'domain' => 'www.ulb.ac.be',
                'expectedDomain' => 'www.ulb.ac.be',
            ],
            'ASCII to IDN domain' => [
                'domain' => 'www.xn--85x722f.xn--55qx5d.cn',
                'expectedDomain' => 'www.食狮.公司.cn',
            ],
            'IDN to IDN domain' => [
                'domain' => new class () implements Stringable {
                    public function __toString(): string
                    {
                        return 'www.食狮.公司.cn';
                    }
                },
                'expectedDomain' => 'www.食狮.公司.cn',
            ],
            'empty string domain and null suffix' => [
                'domain' => '',
                'expectedDomain' => '',
            ],
            'domain with null suffix' => [
                'domain' => 'www.xn--85x722f.xn--55qx5d.cn',
                'expectedDomain' => 'www.食狮.公司.cn',
            ],
            'domain with URLencoded data' => [
                'domain' => 'b%C3%A9b%C3%A9.be',
                'expectedDomain' => 'b%C3%A9b%C3%A9.be',
            ],
        ];
    }

    #[DataProvider('toAsciiProvider')]
    public function testToAscii(Stringable|string $domain, string $expectedDomain): void
    {
        self::assertSame($expectedDomain, Converter::toAscii($domain)->domain());
    }

    /**
     * @return iterable<string,array{domain:Stringable|string, expectedDomain:string}>
     */
    public static function toAsciiProvider(): iterable
    {
        return [
            'simple domain' => [
                'domain' => 'www.ulb.ac.be',
                'expectedDomain' => 'www.ulb.ac.be',
            ],
            'simple domain with root label' => [
                'domain' => 'www.ulb.ac.be.',
                'expectedDomain' => 'www.ulb.ac.be.',
            ],
            'ASCII to ASCII domain' => [
                'domain' => new class () implements Stringable {
                    public function __toString(): string
                    {
                        return 'www.xn--85x722f.xn--55qx5d.cn';
                    }
                },
                'expectedDomain' => 'www.xn--85x722f.xn--55qx5d.cn',
            ],
            'ASCII to IDN domain' => [
                'domain' => 'www.食狮.公司.cn',
                'expectedDomain' => 'www.xn--85x722f.xn--55qx5d.cn',
            ],
        ];
    }

    public function testExceptionThrownOnConversionToAsciiIfTheDomainIsTooLong(): void
    {
        self::assertNotEmpty(Converter::toAscii(str_repeat('A', 255))->errors());
    }

    public function testExceptionThrownOnConversionToAsciiIfTheDomainLabelIsTooLong(): void
    {
        self::assertNotEmpty(Converter::toAscii('aa'.str_repeat('A', 64))->errors());
    }

    #[DataProvider('provideIDNUri')]
    public function testHostIsIDN(Stringable|string|null $host, bool $expected): void
    {
        self::assertSame($expected, Converter::isIdn($host));
    }

    public static function provideIDNUri(): iterable
    {
        yield 'ascii host' => [
            'host' => new class () implements Stringable {
                public function __toString(): string
                {
                    return 'www.example.com';
                }
            },
            'expected' => false,
        ];

        yield 'ascii host with invalid converted i18n' => [
            'host' => 'www.xn--ample.com',
            'expected' => false,
        ];

        yield 'idn host' => [
            'host' => 'www.bébé.be',
            'expected' => true,
        ];

        yield 'empty host' => [
            'host' => '',
            'expected' => false,
        ];

        yield 'null host' => [
            'host' => null,
            'expected' => false,
        ];

        yield 'idn host with a valid conversion result' => [
            'host' => Converter::toAsciiOrFail('www.bébé.be'),
            'expected' => true,
        ];

        yield 'idn host with an invalid conversion result' => [
            'host' => 'www.％００.com',
            'expected' => false,
        ];

        yield 'idn host with URL encoded characters' => [
            'host' => 'b%C3%A9b%C3%A9.be',
            'expected' => true,
        ];
    }
}
