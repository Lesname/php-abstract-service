<?php

declare(strict_types=1);

namespace LesAbstractService\Http\Resource\Handler;

use Override;
use RuntimeException;
use LesHydrator\Hydrator;
use LesDomain\Event\Event;
use Psr\Clock\ClockInterface;
use LesHttp\Router\Route\Route;
use LesDomain\Event\Store\Store;
use LesDomain\Event\Property\Headers;
use Psr\Http\Message\ServerRequestInterface;
use LesValueObject\String\Exception\TooLong;
use LesValueObject\String\Exception\TooShort;
use LesValueObject\Number\Exception\MaxOutBounds;
use LesValueObject\Number\Exception\MinOutBounds;
use LesHttp\Middleware\Route\Handler\RouteHandler;
use LesValueObject\Number\Int\Date\MilliTimestamp;
use LesValueObject\Number\Exception\NotMultipleOf;
use LesHttp\Router\Route\Data\Exception\ValueNotSet;
use LesValueObject\String\Format\Exception\NotFormat;
use LesHttp\Middleware\Route\Handler\Response\HandleResponse;

abstract class AbstractEventRouteHandler implements RouteHandler
{
    /**
     * @psalm-impure
     */
    abstract protected function createResponse(ServerRequestInterface $request, Event $event): HandleResponse;

    /**
     * @psalm-pure
     */
    public function __construct(
        private readonly Hydrator $hydrator,
        private readonly Store $store,
        private readonly ClockInterface $clock,
    ) {
    }

    /**
     * @throws MaxOutBounds
     * @throws MinOutBounds
     * @throws NotFormat
     * @throws NotMultipleOf
     * @throws TooLong
     * @throws TooShort
     * @throws ValueNotSet
     */
    #[Override]
    public function handle(ServerRequestInterface $request, Route $route): HandleResponse
    {
        $event = $this->makeEvent($request, $route);
        $this->store->persist($event);

        return $this->createResponse($request, $event);
    }

    /**
     * @throws MaxOutBounds
     * @throws MinOutBounds
     * @throws NotFormat
     * @throws NotMultipleOf
     * @throws TooLong
     * @throws TooShort
     * @throws ValueNotSet
     */
    protected function makeEvent(ServerRequestInterface $request, Route $route): Event
    {
        return $this->hydrator->hydrate(
            $this->getEventClass($request, $route),
            $this->getEventData($request),
        );
    }

    /**
     * @return class-string<Event>
     *
     * @throws ValueNotSet
     */
    protected function getEventClass(ServerRequestInterface $request, Route $route): string
    {
        $event = $route->getOptions()->get('event');

        if (!is_string($event) || !is_subclass_of($event, Event::class)) {
            throw new RuntimeException();
        }

        return $event;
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
    protected function getEventData(ServerRequestInterface $request): array
    {
        $data = $request->getParsedBody();
        assert(is_array($data));

        $data['occurredOn'] = MilliTimestamp::fromDateTime($this->clock->now());
        $data['headers'] = Headers::fromRequest($request);

        return $data;
    }
}
