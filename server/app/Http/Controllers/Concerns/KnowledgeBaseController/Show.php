<?php

namespace App\Http\Controllers\Concerns\KnowledgeBaseController;

trait Show
{
    public function show(string $slug)
    {
        $allArticles = $this->getArticles();
        $flat = [];
        foreach ($allArticles as $category) {
            foreach ($category['articles'] as $article) {
                $article['category'] = $category['name'];
                $flat[] = $article;
            }
        }
        $currentIndex = null;
        $siblings = [];
        $currentCategory = null;
        foreach ($allArticles as $category) {
            foreach ($category['articles'] as $i => $article) {
                if ($article['slug'] === $slug) {
                    $article['category'] = $category['name'];
                    $currentCategory = $category;
                    $siblings = $category['articles'];
                    // Find position in flat list for prev/next
                    foreach ($flat as $fi => $fa) {
                        if ($fa['slug'] === $slug) {
                            $currentIndex = $fi;
                            break;
                        }
                    }
                    $prev = $currentIndex > 0 ? $flat[$currentIndex - 1] : null;
                    $next = $currentIndex !== null && $currentIndex < count($flat) - 1 ? $flat[$currentIndex + 1] : null;
                    return view('help.show', compact('article', 'siblings', 'prev', 'next'));
                }
            }
        }
        abort(404);
    }
}
