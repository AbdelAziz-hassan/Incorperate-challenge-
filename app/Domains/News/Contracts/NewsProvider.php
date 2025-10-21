<?php

namespace App\Domains\News\Contracts;

interface NewsProvider
{
    public function items(array $params = []): array;

    public function dataSourceId(): int;
}
