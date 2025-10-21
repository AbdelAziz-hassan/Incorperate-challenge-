<?php

namespace App\Domains\News\Contracts;

interface NewsClient
{
    public function fetch(array $params = []): array;
}
