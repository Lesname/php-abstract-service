<?php

declare(strict_types=1);

namespace LesAbstractService\Exception;

use Throwable;

/**
 * @psalm-immutable
 *
 * @deprecated use ServiceException
 */
interface AbstractServiceException extends Throwable
{
}
