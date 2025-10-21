<?php

namespace App\Domains\News\Services;

use App\Domains\News\Contracts\ProviderFactory;

final class NewsSyncService
{
    public function __construct(
        private readonly ProviderFactory $factory,
        private readonly NewsUpsert $upserter
    ) {}

    public function sync(array $sources, array $filters = []): array
    {
        $stats = [];

        foreach ($sources as $source) {
            $provider = $this->factory->byId((int)$source);
            $page = 1;
            $pageSize = (int)($filters['pageSize'] ?? 50);
            $totalUpserted = 0;
            $fetched = 0;

            do {
                $params = array_merge($filters, [
                    'page' => $page,
                    'pageSize' => $pageSize,
                ]);

                $items = $provider->items($params);
                $count = count($items);
                $fetched += $count;

                if ($count > 0) {
                    $totalUpserted += $this->upserter->upsert($items);
                    $page++;
                }

            } while ($count === $pageSize);

            $stats[$provider->dataSourceId()] = [
                'fetched'  => $fetched,
                'upserted' => $totalUpserted,
            ];
        }

        return $stats;
    }
}
