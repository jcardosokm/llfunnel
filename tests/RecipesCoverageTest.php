<?php

declare(strict_types=1);

namespace Llfunnel\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
class RecipesCoverageTest extends TestCase
{
    public function testEveryPhpStanIdentifierHasARecipe(): void
    {
        $recipes = file_get_contents(__DIR__ . '/../recipes/phpstan.md');
        self::assertIsString($recipes);

        $identifiers = $this->identifiersInSource(__DIR__ . '/../src');

        self::assertNotSame([], $identifiers, 'No llfunnel identifiers found in src; the scanner is broken.');

        foreach ($identifiers as $identifier) {
            self::assertMatchesRegularExpression(
                '/^## .*' . preg_quote($identifier, '/') . '/m',
                $recipes,
                sprintf('%s has no recipe heading in recipes/phpstan.md.', $identifier),
            );
        }
    }

    /**
     * @return list<string>
     */
    private function identifiersInSource(string $directory): array
    {
        $identifiers = [];
        $iterator    = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory));

        foreach ($iterator as $file) {
            if ($file instanceof \SplFileInfo === false || $file->isFile() === false || $file->getExtension() !== 'php') {
                continue;
            }

            $contents = file_get_contents($file->getPathname());
            if ($contents === false) {
                continue;
            }

            preg_match_all("/'(llfunnel\\.[a-zA-Z]+)'/", $contents, $matches);
            foreach ($matches[1] as $identifier) {
                $identifiers[$identifier] = $identifier;
            }
        }

        ksort($identifiers);

        return array_values($identifiers);
    }
}
