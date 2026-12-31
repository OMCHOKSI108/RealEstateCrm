<?php

namespace App\Http\Controllers\Concerns\KnowledgeBaseController;

trait Index
{
    public function index(\Illuminate\Http\Request $request)
    {
        $articles = $this->getArticles();
        $search = $request->input('q');
        if ($search) {
            $search = strtolower($search);
            $articles = array_map(function ($category) use ($search) {
                $category['articles'] = array_filter($category['articles'], function ($article) use ($search) {
                    return str_contains(strtolower($article['title']), $search) || str_contains(strtolower(strip_tags($article['body'])), $search) || collect($article['tags'] ?? [])->contains(fn($tag) => str_contains(strtolower($tag), $search));
                });
                return $category;
            }, $articles);
            $articles = array_filter($articles, fn($cat) => !empty($cat['articles']));
        }
        return view('help.index', compact('articles', 'search'));
    }
}
