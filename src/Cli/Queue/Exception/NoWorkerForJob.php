<?php

declare(strict_types=1);

namespace LesAbstractService\Cli\Queue\Exception;

use Exception;
use LesAbstractService\Exception\ServiceException;
use LesAbstractService\Exception\AbstractServiceException;

/**
 * @psalm-immutable
 *
 * @psalm-suppress MutableDependency
 * @psalm-suppress DeprecatedInterface
 *
 * @phpstan-ignore class.implementsDeprecatedInterface
 */
final class NoWorkerForJob extends Exception implements AbstractServiceException, ServiceException
{
    public function __construct(public readonly string $jobName)
    {
        parent::__construct("No worker found for job: {$this->jobName}");
    }
}
