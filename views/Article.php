<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Tạm thời mock dữ liệu do chưa có Database
    public function resolveRouteBinding($value, $field = null)
    {
        $article = new self();
        $article->id = $value;
        $article->title = 'Tiêu đề bài viết mock số ' . $value;
        $article->body = 'Nội dung mock cho Route Model Binding...';
        return $article;
    }
}