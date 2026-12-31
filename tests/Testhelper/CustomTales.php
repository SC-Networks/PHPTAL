<?php
declare(strict_types=1);

/**
 * PHPTAL templating engine
 *
 * Originally developed by Laurent Bedubourg and Kornel Lesiński
 *
 * @category HTML
 * @package  PHPTAL
 * @author   Laurent Bedubourg <lbedubourg@motion-twin.com>
 * @author   Kornel Lesiński <kornel@aardvarkmedia.co.uk>
 * @author   See contributors list @ github
 * @license  http://www.gnu.org/licenses/lgpl.html GNU Lesser General Public License
 * @link     http://phptal.org/
 * @link     https://github.com/SC-Networks/PHPTAL
 */

namespace Tests\Testhelper;

use PhpTal\Php\TalesInternal;
use PhpTal\TalesInterface;

class CustomTales implements TalesInterface
{
    public static function upper(string $src, bool $nothrow): string
    {
        return 'strtoupper((string) ' . TalesInternal::compileToPHPExpression($src, $nothrow) . ')';
    }

    public static function split(string $src, bool $nothrow): string
    {
        return "explode(',', " . TalesInternal::compileToPHPExpression($src, $nothrow) . ')';
    }

    /**
     * @return array<string>
     */
    public static function alternatives(string $src, bool $nothrow): array
    {
        return ['null', "'fallback'"];
    }

    public static function statement(string $src, bool $nothrow): string
    {
        return 'strtoupper("a");';
    }

    public function notStatic(string $src, bool $nothrow): string
    {
        return "''";
    }
}
