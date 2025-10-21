<?php

namespace App\Domains\News\Services;

use App\Domains\News\DTO\NewsDTO;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class NewsUpsert
{
    /**
     * @param NewsItem[] $items
     * @return int number of rows inserted/updated
     */
    public function upsert(array $items): int
    {
        if (!$items) {
            return 0;
        }

        $rows = array_map(function (NewsDTO $article) {
            return [
                'data_source_id' => $article->dataSourceId,
                'source_id'      => $article->sourceId,
                'author'         => $article->author,
                'title'          => $article->title,
                'description'    => $article->description,
                'image'          => $article->image,
                'content'        => $article->content,
                'category'       => $article->category,
                'published_at'   => Carbon::parse($article->publishedAt) ?? null,
                'updated_at'     => now(),
                'created_at'     => now(),
            ];
        }, $items);

        DB::table('news')->upsert(
            $rows,
            ['data_source_id', 'source_id'],
            ['author','title','description','image','content','category','published_at','updated_at']
        );

        return count($rows);
    }
}
