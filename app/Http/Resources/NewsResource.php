<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'data_source_id' => $this->data_source_id,
            'source_id'      => $this->source_id,
            'author'         => $this->author,
            'title'          => $this->title,
            'description'    => $this->description,
            'image'          => $this->image,
            'content'        => $this->content,
            'category'       => $this->category,
            'published_at'   => optional($this->published_at)->toIso8601String(),
        ];
    }
}