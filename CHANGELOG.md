# Changelog

All Notable changes to `League\Uri\Interfaces` will be documented in this file

## [Next](https://github.com/thephpleague/uri-interfaces/compare/7.10.1...master) - TBD

### Added

- `Converter::domainToAscii` implements the WHATWG URL "domain to ASCII" algorithm
- `Idna\ValidationMode` enum to select the lenient or strict validation of `Converter::domainToAscii`
- `Idna\Option` implements the Conditionable interface

### Fixed

- None

### Deprecated

- None

### Removed

- None

## [7.10.1](https://github.com/thephpleague/uri-interfaces/compare/7.10.0...7.10.1) - 2026-11-28

### Added

- None

### Fixed

- Keep rootless paths rootless when resolving dot segments [#238](https://github.com/thephpleague/uri-src/pull/238) by [bardrop](https://github.com/bardrop)
- URLSearchParams: Replace PHP 8.6 deprecated spl_object_hash [#239](https://github.com/thephpleague/uri-src/pull/239) by [reedy](https://github.com/reedy)
- Reject invalid references when resolving in the polyfill [#241](https://github.com/thephpleague/uri-src/pull/241) by [bardrop](https://github.com/bardrop)

### Deprecated

- None

### Removed

- None

## [7.10.0](https://github.com/thephpleague/uri-interfaces/compare/7.9.1...7.10.0) - 2026-11-04

### Added

- `HostRecord::encoded`

### Fixed

- `Encoder::normalizeHost` Host encoding and normalization [#230](https://github.com/thephpleague/uri-src/issues/230)
- `HostRecord` Host validation and Unicode/Ascii convertion [#230](https://github.com/thephpleague/uri-src/issues/230)
- `Encoder::isQueryEncoded` Should follow the rules from RFC3986  [#229](https://github.com/thephpleague/uri-src/issues/229)

### Deprecated

- None

### Removed

- None

## [7.9.1](https://github.com/thephpleague/uri-interfaces/compare/7.9.0...7.9.1) - 2026-10-27

### Added 

- None

### Fixed

- Reject URI ports that overflow PHP_INT_MAX instead of clamping them [#227](https://github.com/thephpleague/uri-src/pull/228) by [wleeaf](https://github.com/wleeaf)
- `Encoder::normalizeHost` Lowercase percent-decoded letters when normalizing the host [#227](https://github.com/thephpleague/uri-src/pull/227) by [wleeaf](https://github.com/wleeaf)
- Drop the base URI fragment when resolving an empty reference [#226](https://github.com/thephpleague/uri-src/pull/226) by [wleeaf](https://github.com/wleeaf)
- Fix data URI with only ;base64 parameter being rejected [#225](https://github.com/thephpleague/uri-src/pull/225) by [ViniTou](https://github.com/ViniTou)

### Deprecated

- None

### Removed

- None

## [7.9.0](https://github.com/thephpleague/uri-interfaces/compare/7.8.1...7.9.0) - 2026-10-16

### Added

- `HostRecord::parse` returns a new `HostRecord` or `null` complements `HostRecord::from`

### Fixed

- `Encoder` URI component encoding [#191](https://github.com/thephpleague/uri-src/pull/191)
- Preserve the root when removeDotSegments pops past it (RFC 3986 §5.2.4) [#190](https://github.com/thephpleague/uri-src/pull/190)
- `UriString` URI normalization algorithm to be inline with PHP's Uri extension

### Deprecated

- None

### Removed

- None

## [7.8.1](https://github.com/thephpleague/uri-interfaces/compare/7.8.0...7.8.1) - 2026-03-16

### Added

- None

### Fixed

- `Host::isIp` is fixed to be more strict.
- `UriString::resolve` regression from previous minor version fixed see issue [#184](https://github.com/thephpleague/uri-src/issues/184)
- `IPv6\Converter::normalize` to handle IPv6 normalization [#22618](https://github.com/php/php-src/issues/22618)

### Deprecated

- None

### Removed

- None

## [7.8.0](https://github.com/thephpleague/uri-interfaces/compare/7.7.0...7.8.0) - 2026-01-16

### Added

- `QueryString::compose` and `QueryString::composeFromValue` a userland improved `http_build_query` method.
- `QueryExtractMode` and `QueryComposeMode` Enum to improve query parsing and building.
- `StringCoercionMode` to normalize type coercion
- Added support for `BackedEnum`
- `FragmentDirective::toFragmentValue`
- `DomainHostInteraface::isSubdomainOf`
- `DomainHostInteraface::hasSubdomain`
- `DomainHostInteraface::isSiblingOf`
- `DomainHostInteraface::parentHost`
- `DomainHostInteraface::commonAncestorWith`
- Added the `Transformable` interface

### Fixed

- Fix issue [#177](https://github.com/thephpleague/uri-src/issues/177) improved userInfo encoding.
- Fix `UriString::resolve` method.
- Fix Type coercion when using the QueryString

### Deprecated

- None

### Removed

- None

## [7.7.0](https://github.com/thephpleague/uri-interfaces/compare/7.6.0...7.7.0) - 2025-12-08

### Added

- `HostRecord` class to normalize parsing and caching Host resolution
- `HostType` Host type enumeration list as defined by RFC3986
- `HostFormat` Host format enumaration list as defined by RFC3986/RFC3987

### Fixed

- `UriString::buildAuthority` should fail if an optional component is present when the host is missing.
- `UriString::build` should fail if an optional component is present when the host is missing.

### Deprecated

- `UriString::isValidHost` use `HostRecord::isValid` method instead

### Removed

- None

## [7.6.0](https://github.com/thephpleague/uri-interfaces/compare/7.5.0...7.6.0) - 2025-11-18

### Added

- `UriComponentInterface::equals`
- `Contidionable` interface
- `UriInterface::resolve`
- `UriInterface::relativize`
- `UriInterface::equals`
- `UriInterface::toNormalizedString`
- `UriInterface::withUsername`
- `UriInterface::withPassword`
- `IPv6\Converter::isIpv6`
- `IPv6\Converter::normalize`
- `UriString::resolve`
- `UriString::removeDotSegments`
- `UriString::normalize`
- `UriString::normalizeAuthority`
- `UriString::containsRfc3986Chars`
- `UriString::containsRfc3987Chars`
- `UriString::isValidScheme`
- `UriString::isValidHost`
- `FeatureDetection::supportsDom`
- `Encoder::decodeNecessary`
- `Encoder::decodePath`
- `Encoder::decodeQuery`
- `Encoder::decodeFragment`
- `Encoder::isUserEncoded`
- `Encoder::isPasswordEncoded`
- `Encoder::isUserInfoEncoded`
- `Encoder::isPathEncoded`
- `Encoder::isQueryEncoded`
- `Encoder::isFragmentEncoded`
- `Encoder::normalizeUser`
- `Encoder::normalizePassword`
- `Encoder::normalizeUserInfo`
- `Encoder::normalizePath`
- `Encoder::normalizeQuery`
- `Encoder::normalizeFragment`
- `Encoder::normalizeHost`

### Fixed

- `UriString::parse` will fail if the URI contains whitespace.
- `UriString::buildUri` allows all arguments to be `null` including the `path`.
- `UriString::buildAuthority` allows the `$user` argument to be `null` and still generate a user info component.

### Deprecated

- `Encoder::decodePartial` replaced by `Encoder::decodeNecessary`

### Removed

- Dependency to `psr/http-factory` package which is never required in the package.

## [7.5.0](https://github.com/thephpleague/uri-interfaces/compare/7.3.1...7.5.0) - 2024-12-08
    
### Added

- `UriInterface::toComponents` returns an associative array containing all URI components values.
- `UriInterface::getUsername` returns the encoded user component of the URI.
- `UriInterface::getPassword` returns the encoded scheme-specific information about how to gain authorization to access the resource.
- `Uri\IPv6\Converter` allows expanding and compressing IPv6.
- `Uri\IPv4\Converter::toIPv6Using6to4` allows converting an IPv4 into an IPv6 host using the 6to4 notation.
- `Uri\IPv4\Converter::toIPv6UsingMapping` allows mapping an IPv4 address into an IPv6 one.
- Using PHP8.4 `Deprecated` attribute to signal deprecated public API methods and constants.
- `HostInterface::encoded` method to RFC3986 URL encode the host

### Fixed

- Adding Host resolution caching to speed up URI parsing in `UriString`
- `Uri\UriString::parseAuthority` accepts `Stringable` object as valid input
- `Uri\IPv4\Converter::toDecimal` also handles 6to4 and IPv4 mapped address algorithm.
- `Uri\QueryString::extract` and `QueryString::convert` stop parsing too early issue [#146](https://github.com/thephpleague/uri-src/issues/146)

### Deprecated

- `UriInterface::getComponents` use `UriInterface::toComponents`

### Removed

- None

## [7.3.1](https://github.com/thephpleague/uri-interfaces/compare/7.3.0...7.3.1) - 2024-02-23

### Added

- None

### Fixed

- Fix package to avoid PHP8.4 deprecation warnings

### Deprecated

- None

### Removed

- None

## [7.3.0](https://github.com/thephpleague/uri-interfaces/compare/7.2.0...7.3.0) - 2023-09-09

### Added

- `League\Uri\Contracts\QueryInterface::withoutPairByKey`
- `League\Uri\Contracts\QueryInterface::withoutPairByValue`
- `League\Uri\Contracts\QueryInterface::withoutPairByKeyValue`
- `League\Uri\Contracts\QueryInterface::toFormData`
- `League\Uri\Contracts\QueryInterface::withoutPairByKeyValue`
- `League\Uri\KeyValuePair\Converter::fromFormData`
- `League\Uri\KeyValuePair\Converter::separator` method
- `League\Uri\KeyValuePair\Converter::encondingMap` method

### Fixed

- `League\Uri\KeyValuePair\Converter` fix encoding when the value is a float or the boolean `false`
- Exception message typo fix [#121](https://github.com/thephpleague/uri-src/pull/121) by [GrahamCampbell](https://github.com/GrahamCampbell)

### Deprecated

- `Contracts\QueryInterface\QueryInterface::withoutPair` use `Contracts\QueryInterface\QueryInterface::withoutPairByKey` instead.

### Removed

- None

## [7.2.0](https://github.com/thephpleague/uri/compare/7.1.0...7.2.0) - 2023-08-30

### Added

- `League\Uri\Idna\Converter::isIdn`
- `League\Uri\Ipv4\Converter::isIpv4`

### Fixed

- Add support for `Stringable` host object in `League\Uri\Idna\Converter` feature.
- Add support for `Stringable` host object in `League\Uri\Exceptions\ConversionFailed` feature.

### Deprecated

- None

### Removed

- None

## [7.1.0](https://github.com/thephpleague/uri/compare/7.0.0...7.1.0) - 2023-08-21

### Added

- `League\Uri\Encoder` to normalize encoding URI and URI components.
- `League\Uri\KeyValuePair\Converter` to parse and build key/value pair string.

### Fixed

- Rewrite `QueryString` classes and fix query encoding for basic RFC3986. [#109](https://github.com/thephpleague/uri-src/issues/109)

### Deprecated

- None

### Removed

- None

## [7.0.0](https://github.com/thephpleague/uri/compare/2.3.0...7.0.0)  - 2023-08-10

### Added

- New method to `UriComponentInterface::value`
- New method to `UriComponentInterface::toString`
- New method to `UserInfoInterface::withUser`
- New method to `UserInfoInterface::withPass`
- New method to `UriInterface::toString`
- New method to `UriInterface::getComponents`
- `League\Uri\IPv4` tools
- `League\Uri\Idna` tools
- `League\Uri\UriString` parser
- `League\Uri\QueryString` parser

### Fixed

- None

### Deprecated

- None

### Removed

- Support for PHP7
- Support for `__set_state`
- `UriComponentInterface::getContent` is removed in favor of `UriComponentInterface::value`
- `UriComponentInterface::withContent` is removed with no replacement use other means to change the value of the component.
- `UserInfoInterface::withUserInfo` is removed in favor of `UserInfoInterface::withUser` and `UserInfoInterface::withPass`.
- `HostInfoInterface::labels` is removed with no replacement use the `IteratorAggregate::getIterator` method instead.
- `SegmentedPathInterface::segments` is removed with no replacement use the `IteratorAggregate::getIterator` method instead.
- `League\Uri\Idna\Idna` use `League\Uri\Idna\Converter` instead
- `League\Uri\Idna\IdnaInfo` use `League\Uri\Idna\Result` instead
- `League\Uri\Exception\IdnSupportMissing` use `League\Uri\Exception\MissingFeature` instead

## 2.3.0 - 2021-06-28

### Added

- IDNA processing classes

### Fixed

- None

### Deprecated

- None

### Removed

- Support for PHP7.1

## 2.2.0 - 2020-10-31

### Added

- Support for PHP8 thanks to of [someniatko](https://github.com/someniatko)

### Fixed

- None

### Deprecated

- None

### Removed

- None

## 2.1.0 - 2020-02-08

### Added

- `League\Uri\Exceptions\FileinfoSupportMissing` based on the work of [Nicolas Grekas](https://github.com/nicolas-grekas)

### Fixed

- Improved docblock.

### Deprecated

- None

### Removed

- None

## 2.0.1 - 2019-12-17

### Added

- Nothing

### Fixed

- Remove useless docblock from `League\Uri\Contract\IpHostInterface::withoutZoneIdentifier`

### Deprecated

- None

### Removed

- None

## 2.0.0 - 2019-10-17

### Added

- `League\Uri\Contract\AuthorityInterface`
- `League\Uri\Contract\DataPathInterface`
- `League\Uri\Contract\DomainHostInterface`
- `League\Uri\Contract\FragmentInterface`
- `League\Uri\Contract\HostInterface`
- `League\Uri\Contract\IpHostInterface`
- `League\Uri\Contract\PathInterface`
- `League\Uri\Contract\PortInterface`
- `League\Uri\Contract\QueryInterface`
- `League\Uri\Contract\SegmentedPathInterface`
- `League\Uri\Contract\UriComponentInterface`
- `League\Uri\Contract\UriException`
- `League\Uri\Contract\UriInterface`
- `League\Uri\Contract\UserInfoInterface`
- `League\Uri\Exception\EncodingNotFound`
- `League\Uri\Exception\IdnSupportMissing`
- `League\Uri\Exception\SyntaxError`

### Fixed

- None

### Deprecated

- None

### Removed

- `League\Uri\Interfaces` namespace
- `League\Uri\UriInterface`
- support for `PHP7.0`

## 1.1.1 - 2018-11-05

### Added

- None

### Fixed

- Make `League\Uri\Interfaces\Uri` implements `League\Uri\UriInterface`

### Deprecated

- None

### Removed

- None

## 1.1.0 - 2018-05-22

### Added

- `League\Uri\UriInterface`.

### Fixed

- None

### Deprecated

- `League\Uri\Interfaces\Uri` use `League\Uri\UriInterface` instead.

### Removed

- None

## 1.0.0 - 2017-01-04

### Added

- None

### Fixed

- None

### Deprecated

- None

### Removed

- `League\Uri\Interfaces\Component`. The interface is moved to the League URI Components package.

## 0.4.0 - 2016-12-09

### Added

- `League\Uri\Interfaces\Path` replaces `League\Uri\Interfaces\PathComponent`
- `League\Uri\Interfaces\Path::isEmpty`

### Fixed

- None

### Deprecated

- None

### Removed

- `League\Uri\Interfaces\CollectionComponent`
- `League\Uri\Interfaces\PathComponent`

## 0.3.0 - 2016-12-01

### Added

- `League\Uri\Interfaces\Component::NO_ENCODING` to remove any specific encoding
- `League\Uri\Interfaces\Component::RFC3986_ENCODING` to specify encoding according to RFC3986 rules
- `League\Uri\Interfaces\Component::RFC3987_ENCODING` to specify encoding according to RFC3987 rules

### Fixed

- Update `Component::getContent` optional parameter default.

### Deprecated

- None

### Removed

- `League\Uri\Interfaces\Component::RFC3986`
- `League\Uri\Interfaces\Component::RFC3987`

## 0.2.0 - 2016-11-29

### Added

- `League\Uri\Interfaces\Component::RFC3986` to specify encoding according to RFC3986 rules
- `League\Uri\Interfaces\Component::RFC3987` to specify encoding according to RFC3987 rules

### Fixed

- `League\Uri\Interfaces\Component::getContent` now takes an optional `$enc_type` parameter
to specify the returned content encoding rules.
- `League\Uri\Interfaces\Uri` docblocks simplified around Exception thrown

### Deprecated

- None

### Removed

- None

## 0.1.0 - 2016-10-17

### Added

- `League\Uri\Interfaces\Component::getContent`
- `League\Uri\Interfaces\Component::withContent`
- `League\Uri\Interfaces\Component::isDefined`

### Fixed

- Renamed `League\Uri\Interfaces\Collection` to `League\Uri\Interfaces\CollectionComponent`
- Renamed `League\Uri\Interfaces\Path` to `League\Uri\Interfaces\PathComponent`

### Deprecated

- None

### Removed

- `League\Uri\Interfaces\UriPart`
- `League\Uri\Interfaces\HierarchicalComponent`
- `League\Uri\Interfaces\Scheme`
- `League\Uri\Interfaces\User`
- `League\Uri\Interfaces\Pass`
- `League\Uri\Interfaces\UserInfo`
- `League\Uri\Interfaces\Host`
- `League\Uri\Interfaces\Port`
- `League\Uri\Interfaces\Path::withoutEmptySegments`
- `League\Uri\Interfaces\Path::hasTrailingSlash`
- `League\Uri\Interfaces\Path::withTrailingSlash`
- `League\Uri\Interfaces\Path::withoutTrailingSlash`
- `League\Uri\Interfaces\Path::getTypecode`
- `League\Uri\Interfaces\Path::withTypecode`
- `League\Uri\Interfaces\Path::FTP_TYPE_ASCII`
- `League\Uri\Interfaces\Path::FTP_TYPE_BINARY`
- `League\Uri\Interfaces\Path::FTP_TYPE_DIRECTORY`
- `League\Uri\Interfaces\Path::FTP_TYPE_EMPTY`
- `League\Uri\Interfaces\HierarchicalPath`
- `League\Uri\Interfaces\DataPath`
- `League\Uri\Interfaces\Query`
- `League\Uri\Interfaces\Fragment`
