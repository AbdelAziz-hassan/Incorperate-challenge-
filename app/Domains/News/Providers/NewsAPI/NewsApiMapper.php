<?php

namespace App\Domains\News\Providers\NewsAPI;

use App\Domains\News\Contracts\NewsMapper;
use App\Domains\News\DTO\NewsDTO;
use App\Models\Source;

final class NewsApiMapper implements NewsMapper
{
    public function __construct(private readonly int $dataSourceId = 1) {}

    public function map(array $rawPayload): array
    {
        $out = [];
        $articles = $rawPayload['articles'] ?? [];
        foreach ($articles as $article) {
            $publishedAt = isset($article['publishedAt']) ? new \DateTimeImmutable($article['publishedAt']) : null;
            $title = (string)($article['title'] ?? '');
            $sourceName = (string)($article['source']['name'] ?? 'unknown');

            $source = Source::firstOrCreate([
                'name' => $sourceName,
                'data_source_id' => $this->dataSourceId,
            ]);

            $out[] = new NewsDTO(
                dataSourceId: $this->dataSourceId,
                sourceId: $source->id,
                author: $article['author'] ?? null,
                title: $title,
                description: $article['description'] ?? null,
                image: $article['urlToImage'] ?? null,
                content: $article['content'] ?? null,
                category: null, 
                publishedAt: $publishedAt
            );
        }
        return $out;
    }
}
