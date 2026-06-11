<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Car;
use App\Models\CoverageArea;
use App\Models\Promo;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function home()
    {
        $cars = Car::where('is_active', true)->with('variants')->get();
        $promos = Promo::where('is_active', true)->latest()->get();
        $articles = Article::latest()->take(3)->get();
        $coverageAreas = CoverageArea::all();

        return view('welcome', compact('cars', 'promos', 'articles', 'coverageAreas'));
    }

    public function cars()
    {
        $cars = Car::where('is_active', true)->with('variants')->get();
        return view('front.cars.index', compact('cars'));
    }

    public function showCar(Car $car)
    {
        abort_if(!$car->is_active, 404);
        $car->load('variants');
        $car->increment('views_count');
        
        $otherCars = Car::where('is_active', true)->where('id', '!=', $car->id)->inRandomOrder()->take(4)->get();
        return view('front.cars.show', compact('car', 'otherCars'));
    }

    public function promos()
    {
        $promos = Promo::where('is_active', true)->latest()->get();
        return view('front.promos.index', compact('promos'));
    }

    public function showPromo(Promo $promo)
    {
        abort_if(!$promo->is_active, 404);
        
        $otherPromos = Promo::where('is_active', true)->where('id', '!=', $promo->id)->latest()->take(3)->get();
        return view('front.promos.show', compact('promo', 'otherPromos'));
    }

    public function articles()
    {
        $articles = Article::latest()->paginate(9);
        return view('front.articles.index', compact('articles'));
    }

    public function showArticle(Article $article)
    {
        $article->increment('views_count');
        
        $recentArticles = Article::where('id', '!=', $article->id)->latest()->take(5)->get();
        return view('front.articles.show', compact('article', 'recentArticles'));
    }
}
