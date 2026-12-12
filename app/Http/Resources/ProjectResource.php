<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title ?? $this->name,
            'slug' => $this->slug,
            'summary' => $this->short_description,
            'thumbnail' => $this->thumbnail ? asset('storage/'.$this->thumbnail) : null,
            'category' => $this->relationLoaded('category') && $this->getRelation('category')
                ? $this->getRelation('category')->name
                : ($this->category ?: ($this->category_id ? \App\Models\Category::find($this->category_id)?->name : null)),
            'technologies' => $this->technologies->pluck('name'),
        ];
    }
}
