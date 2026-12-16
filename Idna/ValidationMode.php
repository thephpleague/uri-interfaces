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

/**
 * WHATWG "domain to ASCII" beStrict flag.
 *
 * Strict sets UseSTD3ASCIIRules, CheckHyphens and VerifyDnsLength to true; Lenient sets them to false.
 *
 * @see https://url.spec.whatwg.org/#concept-domain-to-ascii
 */
enum ValidationMode
{
    case Lenient;
    case Strict;
}
