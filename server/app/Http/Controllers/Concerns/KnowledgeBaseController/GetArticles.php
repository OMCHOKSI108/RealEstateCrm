<?php

namespace App\Http\Controllers\Concerns\KnowledgeBaseController;

trait GetArticles
{
    protected function getArticles(): array
    {
        return require base_path('app/Content/KnowledgeBase/index.php');
    }
}
