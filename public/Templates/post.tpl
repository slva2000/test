<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статья — {$post.title}</title>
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
        <a href="?page=home" class="link-all">← На главную страницу</a>
    </div>

    <article class="full-post">
        <div class="post-header">
            <h1 class="main-title">{$post.title}</h1>
            <div class="meta-data">
                <span>Дата публикации: {$post.created_at}</span>
                <span class="divider">/</span>
                <span>Число просмотров: {$post.views}</span>
            </div>
        </div>

        {if $post.image}
            <div class="main-photo">
                <img src="img/{$post.image}" alt="{$post.title}">
            </div>
        {/if}

        <section class="article-text">
            {$post.content}
        </section>

        <div class="navigation-link" style="margin-top: 30px;">
            <a href="javascript:history.back()" class="btn-more">Вернуться назад</a>
        </div>
    </article>
</main>

<footer class="site-footer">
    <div class="content-box">
        <p>&copy; 2026 Все права защищены. Личный блог.</p>
    </div>
</footer>

</body>
</html>
