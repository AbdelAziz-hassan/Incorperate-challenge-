<?php

namespace App\Domains\News\DTO;

final class NewsDTO
{
    public function __construct(
        public readonly int $dataSourceId,   
        public readonly string $sourceId,    
        public readonly ?string $author,
        public readonly string $title,
        public readonly ?string $description,
        public readonly ?string $image,
        public readonly ?string $content,
        public readonly ?string $category,
        public readonly ?\DateTimeInterface $publishedAt
    ) {}

    public function toArray(): array
    {
        return [
            'data_source_id' => $this->dataSourceId,
            'source_id'      => $this->sourceId,
            'author'         => $this->author,
            'title'          => $this->title,
            'description'    => $this->description,
            'image'          => $this->image,
            'content'        => $this->content,
            'category'       => $this->category,
            'published_at'   => $this->publishedAt?->format('Y-m-d H:i:s'),
        ];
    }
}
