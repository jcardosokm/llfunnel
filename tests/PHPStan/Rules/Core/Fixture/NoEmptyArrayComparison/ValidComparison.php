<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core\Fixture\NoEmptyArrayComparison;

final class ValidComparison
{
    public function check(array $items, array $other, mixed $value): bool
    {
        if ($items === [1]) {
            return false;
        }

        if ($items === $other) {
            return false;
        }

        if (count($items) === 0) {
            return true;
        }

        return ($value <=> []) === 0;
    }
}
