<?php

/**
 * siliconyouth/pseudoc — name reserved for the Pseudo programming language CLI.
 *
 * `pseudoc` is the canonical CLI binary name for the Pseudo language.
 * This Packagist package reserves the matching universal-package-name
 * slot, alongside the `siliconyouth/pseudo-lang` sibling reservation.
 *
 * The Pseudo language is currently in pre-v1 development. The actual
 * PHP bindings (if PHP ever becomes a target — currently not in
 * ADR-0032's 10 official targets) or simply a stable name reservation
 * will be published to Packagist when v1.0 Ludens ships.
 *
 * Until then:
 *   Source:        https://github.com/siliconyouth/pseudo
 *   Marketing:     https://pseudo-lang.com (lands at v1.0)
 *
 * License: MIT OR Apache-2.0
 * Owner:   Vladimir Dukelic <vladimir@dukelic.com>
 */

declare(strict_types=1);

namespace SiliconYouth\Pseudoc;

final class Reserved
{
    public const RESERVED   = true;
    public const STATUS     = 'pre-v1';
    public const HOMEPAGE   = 'https://pseudo-lang.com';
    public const REPOSITORY = 'https://github.com/siliconyouth/pseudo';

    public static function notice(): string
    {
        return "\n  pseudoc — name reserved for the Pseudo programming language CLI.\n\n"
            . "  The actual package will be published when v1.0 Ludens ships.\n"
            . "  Source: " . self::REPOSITORY . "\n";
    }
}
