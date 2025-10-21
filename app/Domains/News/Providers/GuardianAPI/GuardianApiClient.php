<?php

namespace App\Domains\News\Providers\GuardianAPI;

use App\Domains\News\Contracts\NewsClient;
use Illuminate\Support\Facades\Http;

final class GuardianApiClient implements NewsClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $apiKey
    ) {}

    public static function fromConfig(): self
    {
        $guardianConfig = config('news.guardian');
        return new self($guardianConfig['base_url'], $guardianConfig['key']);
    }

    public function fetch(array $params = []): array
    {
        $defaults = config('news.guardian.default', []);
        $query = $defaults;
        if (!empty($params['from'])) { 
            $query['from-date'] = $params['from']; 
            unset($query['from']); 
        }
        if (!empty($params['to'])) { 
            $query['to-date'] = $params['to'];   
            unset($query['to']); 
        }
        foreach ($params as $key => $value) {
            if ($value !== null && $value !== '') {
                $query[$key] = $value;
            }
        }

        $query['apiKey'] = $this->apiKey;


        $response = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->get('/search', $query);

        return $response->json();
    }
}