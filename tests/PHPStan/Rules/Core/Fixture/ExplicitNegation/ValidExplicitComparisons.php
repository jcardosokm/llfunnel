<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core\Fixture\ExplicitNegation;

use stdClass;

final class ValidExplicitComparisons
{
    /**
     * @param array<string, mixed> $map
     */
    public function check(bool $flag, ?stdClass $object, array $map, int $left, int $right): bool
    {
        if ($flag === false) {
            return false;
        }

        if ($object === null) {
            return false;
        }

        if ($object instanceof stdClass === false) {
            return false;
        }

        if (isset($map['key']) === false) {
            return false;
        }

        return $left !== $right;
    }
}
