<?php

declare(strict_types=1);

namespace LesAbstractService\Http\Resource\Handler;

use RuntimeException;
use LesHydrator\Hydrator;
use Psr\Clock\ClockInterface;
use LesEvent\Publisher\Publisher;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\ContainerExceptionInterface;
use LesResource\Identifier\Generator\IdentifierGenerator;

final class CreateEventRouteHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): CreateEventRouteHandler
    {
        $config = $container->get('config');
        assert(is_array($config));

        assert(is_array($config['self']));
        assert(is_string($config['self']['name']));

        if (preg_match('/^[a-z]+\.(?<projectName>[a-z]+)\.(prod|dev|local)$/i', $config['self']['name'], $matches) !== 1) {
            throw new RuntimeException('Cannot find project name');
        }

        $identifierGenerator = $container->get(IdentifierGenerator::class);
        assert($identifierGenerator instanceof IdentifierGenerator);

        $hydrator = $container->get(Hydrator::class);
        assert($hydrator instanceof Hydrator);

        $publisher = $container->get(Publisher::class);
        assert($publisher instanceof Publisher);

        $clock = $container->get(ClockInterface::class);
        assert($clock instanceof ClockInterface);

        return new CreateEventRouteHandler(
            $identifierGenerator,
            $matches['projectName'],
            $hydrator,
            $publisher,
            $clock,
        );
    }
}
