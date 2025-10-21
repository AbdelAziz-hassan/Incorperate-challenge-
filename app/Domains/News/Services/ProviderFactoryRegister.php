<?php

namespace App\Domains\News\Services;

use App\Domains\News\Contracts\NewsProvider;
use App\Domains\News\Contracts\ProviderFactory;
use App\Domains\News\Providers\GuardianAPI\GuardianApiClient;
use App\Domains\News\Providers\GuardianAPI\GuardianApiMapper;
use App\Domains\News\Providers\GuardianAPI\GuardianApiProvider;
use App\Domains\News\Providers\NewsAPI\NewsApiClient;
use App\Domains\News\Providers\NewsAPI\NewsApiMapper;
use App\Domains\News\Providers\NewsAPI\NewsApiProvider;
use App\Domains\News\Providers\Nytimes\NytimesApiMapper;
use App\Domains\News\Providers\NytimesAPI\NytimesApiClient;
use App\Domains\News\Providers\NytimesAPI\NytimesApiProvider;
use InvalidArgumentException;

final class ProviderFactoryRegister implements ProviderFactory
{
    private array $byId = [];

    public function __construct()
    {
        $this->register(
            id: 1,
            factory: function (): NewsProvider {
                $client = NewsApiClient::fromConfig();
                $mapper = new NewsApiMapper(dataSourceId: 1);
                return new NewsApiProvider($client, $mapper, dataSourceId: 1);
            }
        );

        $this->register(
            id: 2,
            factory: function (): NewsProvider {
                $client = GuardianApiClient::fromConfig();
                $mapper = new GuardianApiMapper(dataSourceId: 2);
                return new GuardianApiProvider($client, $mapper, dataSourceId: 2);
            }
        );

        $this->register(
            id: 3,
            factory: function (): NewsProvider {
                $client = NytimesApiClient::fromConfig();
                $mapper = new NytimesApiMapper(dataSourceId: 3);
                return new NytimesApiProvider(
                    $client,
                    $mapper,
                    dataSourceId: 3,
                );
            }
        );
    }

    private function register(int $id, callable $factory): void
    {
        $this->byId[$id] = $factory;
    }

    public function byId(int $dataSourceId): NewsProvider
    {
        if (!isset($this->byId[$dataSourceId])) {
            throw new InvalidArgumentException("No provider registered for id={$dataSourceId}");
        }
        return ($this->byId[$dataSourceId])();
    }
}
