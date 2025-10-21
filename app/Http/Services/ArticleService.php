<?php

namespace App\Http\Services;

use App\Models\News;
use App\Models\UserPreference;
use Illuminate\Database\Eloquent\Builder;

class ArticleService
{
    public static function queryArticles(array $params)
    {
        $query = News::query()->select('news.*');

        if (!empty($params['sources'])) {
            $query->join('data_sources', 'data_sources.id', '=', 'news.data_source_id')
              ->whereIn('data_sources.slug', $params['sources']);
        }

        if (!empty($params['data_source_ids'])) {
            $query->whereIn('news.data_source_id', $params['data_source_ids']);
        }

        if (!empty($params['q'])) {
            $term = '%' . str_replace('%', '\%', $params['q']) . '%';
            $query->where(function (Builder $x) use ($term) {
                $x->where('title', 'like', $term)
                  ->orWhere('description', 'like', $term)
                  ->orWhere('content', 'like', $term)
                  ->orWhere('author', 'like', $term);
            });
        }

        if (!empty($params['date_from'])) {
            $query->where('published_at', '>=', $params['date_from']);
        }
        if (!empty($params['date_to'])) {
            $query->where('published_at', '<=', $params['date_to']);
        }

        if (!empty($params['authors'])) {   
            $query->whereIn('author', $params['authors']);
        }
        if (!empty($params['categories'])) {
            $query->whereIn('category', $params['categories']);
        }

        if (!empty($params['apply_user_id'])) {
            $prefs = UserPreference::where('user_id', $params['apply_user_id'])->first();
            if ($prefs) {
                if (!empty($prefs->selected_data_source_ids)) {
                    $query->whereIn('news.data_source_id', $prefs->selected_data_source_ids);
                }
                if (!empty($prefs->selected_authors)) {
                    $query->whereIn('author', $prefs->selected_authors);
                }
                if (!empty($prefs->selected_categories)) {
                       $query->whereIn('category', $prefs->selected_categories);
                }
                if (!empty($prefs->date_from)) {
                    $query->where('published_at', '>=', $prefs->date_from->toDateString());
                }
                if (!empty($prefs->date_to)) {
                    $query->where('published_at', '<=', $prefs->date_to->toDateString());
                }
            }
        }

        $sort = $params['sort'] ?? '-published_at';
        $dir  = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $col  = ltrim($sort, '-');
        if (!in_array($col, ['published_at','title'], true)) {
            $col = 'published_at';
        }
        $query->orderBy($col, $dir);

        $perPage  = (int)($params['per_page'] ?? 20);
        $articles = $query->paginate($perPage)->appends($params);
        return $articles;
    }
}