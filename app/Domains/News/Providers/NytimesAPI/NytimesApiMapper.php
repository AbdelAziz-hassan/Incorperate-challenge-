<?php

namespace App\Domains\News\Providers\Nytimes;

use App\Domains\News\Contracts\NewsMapper;
use App\Domains\News\DTO\NewsDTO;
use App\Models\Source;

final class NytimesApiMapper implements NewsMapper
{
    public function __construct(private readonly int $dataSourceId = 3) {}

    public function map(array $raw): array
    {
        $out = [];
        $articles = $raw['response']['docs'] ?? [];

        foreach ($articles as $article) {
            $pub = isset($article['pub_date']) ? new \DateTimeImmutable($article['pub_date']) : null;

            $sourceName = $article['source'] ?? 'New York Times';
            $source = Source::firstOrCreate([
                'name' => $sourceName,
                'data_source_id' => $this->dataSourceId,
            ]);
            $title = (string)($article['headline']['main'] ?? ($article['abstract'] ?? 'Untitled'));
            $description  = $article['abstract'] ?? $article['snippet'] ?? null;
            $body  = $article['lead_paragraph'] ?? null;

            // Image (select first multimedia with url)
            $image = null;
            if (!empty($article['multimedia']) && is_array($article['multimedia'])) {
                foreach ($article['multimedia'] as $media) {
                    if (!empty($media['url'])) {
                        $image = $media['url'];
                        break;
                    }
                }
            }

            // Author
            $author = null;
            if (!empty($article['byline']['original'])) {
                $author = $article['byline']['original'];
            }

            $out[] = new NewsDTO(
                dataSourceId: $this->dataSourceId,
                sourceId: $source->id,
                author: $author,
                title: $title,
                description: $description,
                image: $image,
                content: $body,
                category: $article['section_name'] ?? null,
                publishedAt: $pub
            );
        }

        return $out;
    }
}
