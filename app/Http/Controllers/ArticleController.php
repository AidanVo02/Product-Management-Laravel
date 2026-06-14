<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $articles = Article::query()
            ->with(['user', 'tags'])
            ->latest()
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }
}
