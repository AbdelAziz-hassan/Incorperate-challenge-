<?php

namespace App\Domains\News\Providers\NewsAPI;

use App\Domains\News\Contracts\NewsClient;
use Illuminate\Support\Facades\Http;

final class NewsApiClient implements NewsClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $apiKey
    ) {}

    public static function fromConfig(): self
    {
        $newsAPIConfig = config('news.newsapi');
        return new self($newsAPIConfig['base_url'], $newsAPIConfig['key']);
    }

    public function fetch(array $params = []): array
    {
        $defaults = config('news.newsapi.default', []);
        $query = $defaults;
        foreach ($params as $key => $value) {
            if ($value !== null && $value !== '') {
                $query[$key] = $value;
            }
        }

        // NewsAPI requires ?apiKey=...
        $query['apiKey'] = $this->apiKey;

        $response = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->get('/everything', $query);

        return $response->json();
    }

}
