<?php
$cars = \App\Models\Car::all();
foreach($cars as $index => $car) {
    $car->image_url = 'https://picsum.photos/seed/car' . $index . '/600/400';
    $car->save();
}

$promos = \App\Models\Promo::all();
foreach($promos as $index => $promo) {
    $promo->image_url = 'https://picsum.photos/seed/promo' . $index . '/1200/600';
    $promo->save();
}

$articles = \App\Models\Article::all();
foreach($articles as $index => $article) {
    $article->image_url = 'https://picsum.photos/seed/article' . $index . '/800/600';
    $article->save();
}
echo "Updated all image URLs successfully!";
