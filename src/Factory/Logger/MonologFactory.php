<?php

declare(strict_types=1);

namespace LesAbstractService\Factory\Logger;

use Monolog\Logger;
use Monolog\Handler\HandlerInterface;
use Monolog\Processor\ProcessorInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Log\LoggerInterface;

final class MonologFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): LoggerInterface
    {
        $config = $container->get('config');
        assert(is_array($config));

        assert(is_array($config['self']));
        assert(is_string($config['self']['name']));

        $processors = [];
        $handlers = [];

        // @phpstan-ignore offsetAccess.nonOffsetAccessible
        if (isset($config[Logger::class]['handlers']) && is_array($config[Logger::class]['handlers'])) {
            foreach ($config[Logger::class]['handlers'] as $key) {
                assert(is_string($key));

                $handler = $container->get($key);
                assert($handler instanceof HandlerInterface);

                $handlers[] = $handler;
            }
        }

        // @phpstan-ignore offsetAccess.nonOffsetAccessible
        if (isset($config[Logger::class]['processors']) && is_array($config[Logger::class]['processors'])) {
            foreach ($config[Logger::class]['processors'] as $key) {
                assert(is_string($key));

                $processor = $container->get($key);
                assert($processor instanceof ProcessorInterface);

                $processors[] = $processor;
            }
        }

        return new Logger(
            $config['self']['name'],
            $handlers,
            $processors,
        );
    }
}
