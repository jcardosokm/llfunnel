<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Symfony;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\InterpolatedStringPart;
use PhpParser\Node\Scalar\InterpolatedString;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Constant\ConstantStringType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\TypeCombinator;
use PHPStan\Type\UnionType;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

/**
 * @implements Rule<MethodCall>
 */
readonly class KernelPhpConfigOnlyRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.kernelPhpConfigOnly';

    public const string MESSAGE = 'Symfony config is PHP only; change the import path in %s '
        . 'to end in .php or remove the non-PHP import.';

    public const string TIP = 'Import only *.php config paths via $container->import() or $routes->import() in %s '
        . 'and convert any *.yaml or *.yml config files it imports to PHP.';

    public function __construct(private ?string $kernelClass)
    {
    }

    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    /**
     * {@inheritDoc}
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $kernelClass = $this->kernelClass;
        if ($kernelClass === null || $kernelClass === '') {
            return [];
        }

        if ($node->name instanceof Identifier === false || $node->name->toLowerString() !== 'import') {
            return [];
        }

        $classReflection = $scope->getClassReflection();
        if ($classReflection === null || $classReflection->getName() !== $kernelClass) {
            return [];
        }

        $receiverType     = TypeCombinator::removeNull($scope->getType($node->var));
        $configuratorType = new UnionType([
            new ObjectType(ContainerConfigurator::class),
            new ObjectType(RoutingConfigurator::class),
        ]);
        if ($configuratorType->isSuperTypeOf($receiverType)->yes() === false) {
            return [];
        }

        if ($node->isFirstClassCallable()) {
            return [];
        }

        $pathExpr = $this->resolvePathExpr($node);
        if ($pathExpr === null || $this->endsWithPhpExtension($pathExpr, $scope)) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(self::MESSAGE, $kernelClass))
                ->identifier(self::IDENTIFIER)
                ->tip(sprintf(self::TIP, $kernelClass))
                ->build(),
        ];
    }

    private function resolvePathExpr(MethodCall $node): ?Expr
    {
        foreach ($node->getArgs() as $index => $arg) {
            if ($arg->unpack) {
                continue;
            }

            if ($arg->name !== null) {
                if ($arg->name->name === 'resource') {
                    return $arg->value;
                }
                continue;
            }

            if ($index === 0) {
                return $arg->value;
            }
        }

        return null;
    }

    private function endsWithPhpExtension(Expr $expr, Scope $scope): bool
    {
        $constantStrings = $scope->getType($expr)->getConstantStrings();
        if (count($constantStrings) !== 0) {
            return array_all(
                $constantStrings,
                static fn(ConstantStringType $constantString): bool => str_ends_with($constantString->getValue(), '.php'),
            );
        }

        if ($expr instanceof Concat) {
            return $this->endsWithPhpExtension($expr->right, $scope);
        }

        if ($expr instanceof InterpolatedString && count($expr->parts) !== 0) {
            $lastPart = end($expr->parts);

            return $lastPart instanceof InterpolatedStringPart && str_ends_with($lastPart->value, '.php');
        }

        return false;
    }
}
