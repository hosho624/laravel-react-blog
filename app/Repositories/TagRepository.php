<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Tag;

class TagRepository
{
    /**
     * 指定された属性に基づいてタグを検索し、存在しない場合は新しく作成します。
     *
     * @param array $attributes
     * @return Tag
     */
    public function firstOrCreate(array $attributes): Tag
    {
        return Tag::firstOrCreate($attributes);
    }
}
