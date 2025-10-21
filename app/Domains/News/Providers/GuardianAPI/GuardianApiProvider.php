<?php

namespace App\Domains\News\Providers\GuardianAPI;

use App\Domains\News\Contracts\NewsClient;
use App\Domains\News\Contracts\NewsMapper;
use App\Domains\News\Contracts\NewsProvider;

final class GuardianApiProvider implements NewsProvider
{
    public function __construct(
        private readonly NewsClient $client,
        private readonly NewsMapper $mapper,
        private readonly int $dataSourceId = 2,
    ) {}

    public function items(array $params = []): array
    {
        $raw = $this->client->fetch($params);
        return $this->mapper->map($raw);
    }

    public function dataSourceId(): int { 
        return $this->dataSourceId; 
    }
}
