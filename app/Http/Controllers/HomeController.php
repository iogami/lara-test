<?php

namespace App\Http\Controllers;

use App\Services\NewsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private NewsService $newsService
    ) {}

    public function index(): View
    {
        $news = $this->newsService->getAllNews();

        return view('home', compact('news'));
    }
}
