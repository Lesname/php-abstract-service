<?php

declare(strict_types=1);

namespace LesAbstractService\Factory\Logger\Monolog;

use Monolog\Level;
use Rollbar\RollbarLogger;
use Monolog\Handler\RollbarHandler;
use Psr\Container\ContainerInterface;

final class RollbarHandlerFactory
{
    public function __invoke(ContainerInterface $container): RollbarHandler
    {
        $config = $container->get('config');
        assert(is_array($config));

        $logger = $container->get(RollbarLogger::class);
        assert($logger instanceof RollbarLogger);

        $level = Level::Debug;

        if (isset($config[RollbarHandler::class]) && is_array($config[RollbarHandler::class])) {
            $settings = $config[RollbarHandler::class];

            if (isset($settings['level'])) {
                $level = $settings['level'];
                assert(is_string($level) || is_int($level) || $level instanceof Level);
            }
        }

        return new RollbarHandler(
            $logger,
            // @phpstan-ignore argument.type
            $level,
        );
    }
}
