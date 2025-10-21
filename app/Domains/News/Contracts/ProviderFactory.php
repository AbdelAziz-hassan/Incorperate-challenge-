<?php

namespace App\Domains\News\Contracts;

interface ProviderFactory
{
    public function byId(int $dataSourceId): NewsProvider;
}