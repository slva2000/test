<?php
$host = 'mysql';
$db   = 'app_db';
$user = 'root';
$pass = 'root';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    // 1. Очистка таблиц перед заполнением (опционально)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0; TRUNCATE post_categories; TRUNCATE posts; TRUNCATE categories; SET FOREIGN_KEY_CHECKS = 1;");

    // 2. Наполняем категории (20 шт)
    $categories = [];
    for ($i = 1; $i <= 20; $i++) {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $name = "Категория $i";
        $stmt->execute([$name, "Описание для ".strtolower($name)]);
        $categories[] = $pdo->lastInsertId();
    }
    echo "Категории созданы...\n";

    // 3. Наполняем посты (100 шт)
    $posts = [];
    for ($i = 1; $i <= 100; $i++) {
        $stmt = $pdo->prepare("INSERT INTO posts (title, image, short_description, content, views) VALUES (?, ?, ?, ?, ?)");
        $title = "Заголовок поста $i";
        $image = rand(1, 3) . ".jpg"; // Рандомная картинка
        $short = "Краткое описание для интересного поста $i. Читайте подробнее!";
        $content = "Полный текст поста $i. Здесь может быть очень много контента...";
        $views = rand(0, 5000);

        $stmt->execute([$title, $image, $short, $content, $views]);
        $posts[] = $pdo->lastInsertId();
    }
    echo "Посты созданы...\n";

    // 4. Связываем посты и категории (рандомно)
    foreach ($posts as $postId) {
        // Каждому посту назначим от 1 до 3 случайных категорий
        $randomCats = (array) array_rand(array_flip($categories), rand(1, 3));

        foreach ($randomCats as $catId) {
            $stmt = $pdo->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (?, ?)");
            $stmt->execute([$postId, $catId]);
        }
    }
    echo "Связи установлены. Готово!";

} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
