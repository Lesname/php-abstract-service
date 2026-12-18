<?php

declare(strict_types=1);

namespace LesAbstractService\Config\Provider;

use Monolog\Logger;
use Rollbar\RollbarLogger;
use Psr\Log\LoggerInterface;
use Psr\Clock\ClockInterface;
use LesAbstractService\Application;
use LesAbstractService\Clock\Clock;
use Monolog\Handler\RollbarHandler;
use Symfony\Component\Clock\NativeClock;
use LesAbstractService\Clock\ActiveClock;
use LesAbstractService\Cli\Queue\QuitCommand;
use LesAbstractService\Cli\Cache\ClearCommand;
use LesAbstractService\Cli\Queue\ProcessCommand;
use LesAbstractService\Cli\Service\UpdateCommand;
use LesAbstractService\Cli\Service\CleanUpCommand;
use LesAbstractService\Cli\Queue\ReanimateCommand;
use LesAbstractService\Cli\Documentor\WriteCommand;
use LesAbstractService\Factory\Logger\MonologFactory;
use Symfony\Contracts\Translation\TranslatorInterface;
use LesAbstractService\Cli\Queue\ProcessCommandFactory;
use LesAbstractService\Cli\Queue\CountProcessingCommand;
use LesAbstractService\Cli\Queue\CountProcessableCommand;
use LesAbstractService\Cli\Documentor\WriteCommandFactory;
use LesAbstractService\Factory\Container\ReflectionFactory;
use LesAbstractService\Factory\Logger\Monolog\RollbarFactory;
use LesAbstractService\Factory\Symfony\Translator\TranslatorFactory;
use LesAbstractService\Factory\Logger\Monolog\RollbarHandlerFactory;
use LesAbstractService\Http\Resource\Handler\CreateEventRouteHandler;
use LesAbstractService\Http\Resource\Handler\UpdateEventRouteHandler;
use LesAbstractService\Http\Resource\Handler\ResultQueryRouteHandler;
use LesAbstractService\Http\Resource\Handler\ResultsQueryRouteHandler;
use LesAbstractService\Http\Resource\Handler\CreateEventRouteHandlerFactory;
use LesAbstractService\Http\Resource\ConditionConstraint\ExistsConditionConstraint;
use LesAbstractService\Http\Resource\ConditionConstraint\VersionConditionConstraint;

final class BaseConfigProvider
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(): array
    {
        return [
            'translator' => [
                'translation' => [
                    'nl_NL' => [
                        __DIR__ . '/../../../docs/translations/nl_NL.php',
                    ],
                    'en_US' => [
                        __DIR__ . '/../../../docs/translations/en_US.php',
                    ],
                ],
            ],
            'shared_by_default' => php_sapi_name() !== 'cli',
            'dependencies' => [
                'aliases' => [
                    LoggerInterface::class => Logger::class,

                    // @phpstan-ignore-next-line
                    Clock::class => ActiveClock::class,

                    ClockInterface::class => NativeClock::class,
                ],
                'invokables' => [
                    // @phpstan-ignore-next-line
                    ActiveClock::class => ActiveClock::class,

                    NativeClock::class => NativeClock::class,
                ],
                'factories' => [
                    Application::class => ReflectionFactory::class,

                    CreateEventRouteHandler::class => CreateEventRouteHandlerFactory::class,
                    UpdateEventRouteHandler::class => ReflectionFactory::class,

                    ResultsQueryRouteHandler::class => ReflectionFactory::class,
                    ResultQueryRouteHandler::class => ReflectionFactory::class,

                    ExistsConditionConstraint::class => ReflectionFactory::class,
                    VersionConditionConstraint::class => ReflectionFactory::class,

                    ClearCommand::class => ReflectionFactory::class,

                    WriteCommand::class => WriteCommandFactory::class,

                    // @phpstan-ignore-next-line
                    CleanUpCommand::class => ReflectionFactory::class,
                    // @phpstan-ignore-next-line
                    UpdateCommand::class => ReflectionFactory::class,

                    Logger::class => MonologFactory::class,

                    RollbarLogger::class => RollbarFactory::class,
                    RollbarHandler::class => RollbarHandlerFactory::class,

                    TranslatorInterface::class => TranslatorFactory::class,

                    CountProcessableCommand::class => ReflectionFactory::class,
                    CountProcessingCommand::class => ReflectionFactory::class,
                    ProcessCommand::class => ProcessCommandFactory::class,
                    QuitCommand::class => ReflectionFactory::class,
                    ReanimateCommand::class => ReflectionFactory::class,
                ],
            ],
            'laminas-cli' => [
                'commands' => [
                    'cache.clear' => ClearCommand::class,

                    'documentor.write' => WriteCommand::class,

                    // @phpstan-ignore-next-line
                    'service.update' => UpdateCommand::class,
                    // @phpstan-ignore-next-line
                    'service.cleanUp' => CleanUpCommand::class,

                    'queue.countProcessable' => CountProcessableCommand::class,
                    'queue.countProcessing' => CountProcessingCommand::class,
                    'queue.process' => ProcessCommand::class,
                    'queue.quit' => QuitCommand::class,
                    'queue.reanimate' => ReanimateCommand::class,
                ],
            ],
            'cors' => [
                'default' => [
                    'methods' => [
                        'POST',
                        'PUT',
                        'PATCH',
                        'QUERY',
                        'DELETE',
                    ],
                    'headers' => [
                        'Accept-Language',
                        'Authorization',
                        'Content-Type',
                        'If-Match',
                        'x-build',
                    ],
                    'maxAge' => 3_600,
                ],
            ],
        ];
    }
}
