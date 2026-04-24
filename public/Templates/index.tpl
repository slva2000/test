<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Блог пользователя</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="top-panel">
    <div class="content-box">
        <div class="site-name">Тест</div>
    </div>
</nav>

<main class="content-box">
    {foreach $categories as $category}
        <section class="category-block">
            <header class="category-header">
                <h2 class="title">{$category.name|upper}</h2>
                <a href="?page=category&id={$category.id}" class="link-all">Перейти в раздел</a>
            </header>

            <div class="items-list">
                {foreach $category.posts as $item}
                    <div class="item-post">
                        <div class="preview">
                            <img src="img/{$item.image}" alt="photo">
                        </div>
                        <div class="info">
                            <h3 class="info-title">{$item.title}</h3>
                            <div class="date-published">{$item.created_at|date_format:"%d.%m.%Y"}</div>
                            <div class="descr">
                                {$item.short_description}
                            </div>
                            <a href="?page=post&id={$item.id}" class="btn-more">Открыть статью</a>
                        </div>
                    </div>
                {/foreach}
            </div>
        </section>
    {/foreach}
</main>

<footer class="site-footer">
    <div class="content-box">
        <span>&copy; 2026 Все права защищены.</span>
    </div>
</footer>

</body>
</html>
