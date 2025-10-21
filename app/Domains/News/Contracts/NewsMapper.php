<?php

namespace App\Domains\News\Contracts;

interface NewsMapper
{
    public function map(array $rawPayload): array;
}
