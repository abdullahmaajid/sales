<?php
$files = [
    'database/seeders/CarSeeder.php' => 'https://picsum.photos/seed/car' . rand(1, 100) . '/600/400',
    'database/seeders/PromoSeeder.php' => 'https://picsum.photos/seed/promo' . rand(1, 100) . '/1200/600',
    'database/seeders/ArticleSeeder.php' => 'https://picsum.photos/seed/article' . rand(1, 100) . '/800/600',
];

foreach ($files as $file => $replacement) {
    $content = file_get_contents($file);
    $content = preg_replace("/'https:\/\/images\.unsplash\.com\/photo-[^']+'/", " 'https://picsum.photos/seed/' . uniqid() . '/600/400'", $content);
    file_put_contents($file, $content);
}
echo "Seeders updated!";
