<?php

declare(strict_types=1);

namespace LesAbstractService\Factory\Logger\Monolog;

use Rollbar\RollbarLogger;
use Psr\Container\ContainerInterface;

final class RollbarFactory
{
    public function __invoke(ContainerInterface $container): RollbarLogger
    {
        $config = $container->get('config');
        assert(is_array($config));
        assert(is_array($config['rollbar']));
        assert(is_array($config['rollbar']['config']));

        return new RollbarLogger($config['rollbar']['config']);
    }
}
