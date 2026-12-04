<?php

declare(strict_types=1);

namespace Msstc4Symfony\LogicBundle\Test\Fixtures;

use Override;
use RuntimeException;
use Symfony\Contracts\Service\ServiceProviderInterface;

/**
 * @implements ServiceProviderInterface<object>
 */
final readonly class ArrayServiceProvider implements ServiceProviderInterface
{
    /**
     * @param array<string, object> $services
     */
    public function __construct(private array $services)
    {
    }

    #[Override]
    public function get(string $id): object
    {
        return $this->services[$id] ?? throw new RuntimeException(sprintf('No service "%s".', $id));
    }

    #[Override]
    public function has(string $id): bool
    {
        return isset($this->services[$id]);
    }

    #[Override]
    public function getProvidedServices(): array
    {
        return array_map(static fn (object $service): string => $service::class, $this->services);
    }
}
