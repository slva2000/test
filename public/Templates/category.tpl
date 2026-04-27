<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список публикаций</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="top-panel">
    <div class="content-box">
        <div class="site-name">Тест</div>
    </div>
</nav>

<main class="content-box">
    <div class="navigation-link">
        <a href="?page=home" class="link-all">← Вернуться на главную</a>
    </div>

    <section class="category-block">
        <header class="category-header">
            <h1 class="title">Статьи в разделе</h1>
        </header>

        <div class="items-list-alt">
            {foreach $posts as $item}
                <article class="item-post-wide">
                    <div class="info">
                        <h3 class="info-title">{$item.title}</h3>
                        <div class="date-published">
                            Опубликовано: {$item.created_at} | Просмотров: {$item.views}
                        </div>
                        <div class="descr">
                            {$item.short_description}
                        </div>
                        <a href="?page=post&id={$item.id}" class="btn-more">Читать полностью</a>
                    </div>
                </article>
                {foreachelse}
                <div class="empty-msg">
                    <p>К сожалению, в данном разделе записей не найдено.</p>
                </div>
            {/foreach}
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="content-box">
        <span>&copy; 2026 Все права защищены.</span>
    </div>
</footer>

</body>
</html>
