<?php

declare(strict_types=1);

namespace LesAbstractService\Config\Provider;

use RuntimeException;
use LesResource\Config\ConfigProvider as ResourceConfigProvider;
use LesEvent\Config\ConfigProvider as EventConfigProvider;
use LesCache\Config\ConfigProvider as CacheConfigProvider;
use LesDatabase\Config\ConfigProvider as DatabaseConfigProvider;
use LesDocumentor\Config\ConfigProvider as DocumentorConfigProvider;
use LesHttp\Config\ConfigProvider as HttpConfigProvider;
use LesHydrator\Config\ConfigProvider as HydratorConfigProvider;
use LesToken\Config\ConfigProvider as TokenConfigProvider;
use LesValidator\Config\ConfigProvider as ValidatorConfigProvider;

final class AppConfigProvider
{
    /** @var array<class-string, callable|null> */
    private array $providers = [
        BaseConfigProvider::class => null,
        CacheConfigProvider::class => null,
        DatabaseConfigProvider::class => null,
        DocumentorConfigProvider::class => null,
        EventConfigProvider::class => null,
        HttpConfigProvider::class => null,
        HydratorConfigProvider::class => null,
        TokenConfigProvider::class => null,
        ValidatorConfigProvider::class => null,
        ResourceConfigProvider::class => null,
    ];

    /**
     * @param array<callable&object> $overwriteProviders
     * @param array<class-string> $excludeProviders
     */
    public function __construct(
        /** @deprecated */
        array $overwriteProviders = [],
        private readonly array $excludeProviders = [],
    ) {
        foreach ($overwriteProviders as $provider) {
            if (!array_key_exists($provider::class, $this->providers)) {
                throw new RuntimeException(sprintf('Provider "%s" is not supported', $provider::class));
            }

            $this->providers[$provider::class] = $provider;
        }
    }

    /**
     * @return array<mixed>
     */
    public function __invoke(): array
    {
        $providers = [];

        foreach ($this->providers as $className => $provider) {
            if (in_array($className, $this->excludeProviders, true)) {
                continue;
            }

            if ($provider === null) {
                $provider = new $className();
                assert(is_callable($provider));
            }

            $providers[] = $provider;
        }

        $merger = new ConfigProviderMerger($providers);

        return $merger();
    }
}
