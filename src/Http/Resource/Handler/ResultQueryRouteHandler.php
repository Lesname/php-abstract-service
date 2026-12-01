<?php

declare(strict_types=1);

namespace LesAbstractService\Http\Resource\Handler;

use Override;
use LesHttp\Middleware\Route\Handler\Response\HandleResponse;
use LesDocumentor\Type\Document\Wrapper\Attribute\DocTypeWrapper;
use LesDocumentor\Type\Document\Wrapper\ResultTypeDocumentWrapper;
use LesHttp\Middleware\Route\Handler\Response\Success\GeneralHandleResponse;

#[DocTypeWrapper(ResultTypeDocumentWrapper::class)]
final class ResultQueryRouteHandler extends AbstractQueryRouteHandler
{
    /**
     * @psalm-pure
     */
    #[Override]
    protected function makeResponse(mixed $output): HandleResponse
    {
        return new GeneralHandleResponse(['result' => $output]);
    }
}
