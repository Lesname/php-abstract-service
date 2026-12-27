<?php

declare(strict_types=1);

namespace LesAbstractService\Http\Resource\Handler;

use Override;
use LesEvent\Event;
use LesHydrator\Hydrator;
use Psr\Clock\ClockInterface;
use LesEvent\Publisher\Publisher;
use Psr\Http\Message\ServerRequestInterface;
use LesValueObject\String\Exception\TooLong;
use LesValueObject\String\Exception\TooShort;
use LesValueObject\Number\Exception\MaxOutBounds;
use LesValueObject\Number\Exception\MinOutBounds;
use LesDocumentor\Route\Attribute\DocHttpResponse;
use LesValueObject\Number\Exception\NotMultipleOf;
use LesDocumentor\Route\Attribute\DocInputProvided;
use LesValueObject\String\Format\Exception\NotFormat;
use LesResource\Identifier\Generator\IdentifierGenerator;
use LesHttp\Middleware\Route\Handler\Response\HandleResponse;
use LesAbstractService\Http\Resource\Handler\Response\CreatedResponse;
use LesHttp\Middleware\Route\Handler\Response\Success\CreatedHandleResponse;

#[DocInputProvided(['id', 'occurredOn', 'headers'])]
#[DocHttpResponse(CreatedResponse::class, 201)]
final class CreateEventRouteHandler extends AbstractEventRouteHandler
{
    /**
     * @psalm-pure
     */
    public function __construct(
        private readonly IdentifierGenerator $identifierGenerator,
        private readonly string $projectName,
        Hydrator $hydrator,
        Publisher $publisher,
        ClockInterface $clock,
    ) {
        parent::__construct($hydrator, $publisher, $clock);
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    protected function createResponse(ServerRequestInterface $request, Event $event): HandleResponse
    {
        assert(isset($event->id));

        return new CreatedHandleResponse(
            [
                'type' => "{$this->projectName}.{$event->target}",
                'id' => $event->id,
            ],
        );
    }

    /**
     * @return array<mixed>
     *
     * @throws TooShort
     * @throws MaxOutBounds
     * @throws MinOutBounds
     * @throws NotMultipleOf
     * @throws NotFormat
     * @throws TooLong
     */
    #[Override]
    protected function getEventData(ServerRequestInterface $request): array
    {
        $data = parent::getEventData($request);

        $data['id'] = $this->identifierGenerator->generate();

        return $data;
    }
}
