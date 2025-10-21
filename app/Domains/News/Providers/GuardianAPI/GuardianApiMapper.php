<?php

namespace App\Domains\News\Providers\GuardianAPI;

use App\Domains\News\Contracts\NewsMapper;
use App\Domains\News\DTO\NewsDTO;
use App\Models\Source;

final class GuardianApiMapper implements NewsMapper
{
    public function __construct(private readonly int $dataSourceId = 1) {}

    public function map(array $rawPayload): array
    {
        $out = [];
        $articles = $rawPayload['response']['results'] ?? [];
        foreach ($articles as $article) {
            $publishedAt = isset($article['webPublicationDate']) ? new \DateTimeImmutable($article['webPublicationDate']) : null;

            $publishedAt = isset($article['webPublicationDate']) ? new \DateTimeImmutable($article['webPublicationDate']) : null;

            $out[] = new NewsDTO(
                dataSourceId: $this->dataSourceId,
                sourceId: (string)($article['id'] ?? null),                     
                author: $article['fields']['byline'] ?? null,
                title: (string)($article['webTitle'] ?? ''),
                description: $article['fields']['trailText'] ?? null,
                image: $article['fields']['thumbnail'] ?? null,
                content: $article['fields']['bodyText'] ?? null,
                category: $article['sectionName'] ?? null,                    
                publishedAt: $publishedAt
            );
        }
        return $out;
    }
}
