<?php

namespace App\Domains\News\Providers\NytimesAPI;

use App\Domains\News\Contracts\NewsClient;
use Illuminate\Support\Facades\Http;

final class NytimesApiClient implements NewsClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $apiKey
    ) {}

    public static function fromConfig(): self
    {
        $cfg = config('news.nytimes');
        return new self($cfg['base_url'], $cfg['key']);
    }

    public function fetch(array $params = []): array
    {
        $mapped = [];
        if (!empty($params['q'])) { 
            $mapped['q'] = $params['q'];
        }
        if (!empty($params['page'])) { 
            $mapped['page'] = max(0, (int)$params['page'] - 1);
        }
        if (!empty($params['pageSize'])) { 
            $mapped['pageSize'] = (int)$params['pageSize'];    
        }
        if (!empty($params['from'])) { 
            $mapped['begin_date'] = str_replace('-', '', $params['from']); 
        }
        if (!empty($params['to'])) { 
            $mapped['end_date']   = str_replace('-', '', $params['to']);   
        }

        $mapped['api-key'] = $this->apiKey;

        $response = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->get('/articlesearch.json', $mapped);

        return $response->json();
    }
}
