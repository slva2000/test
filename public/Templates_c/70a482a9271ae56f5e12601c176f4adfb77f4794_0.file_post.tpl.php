<?php
/* Smarty version 5.8.0, created on 2026-04-24 10:00:01
  from 'file:templates/post.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_69eb3f211d96b3_94224642',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '70a482a9271ae56f5e12601c176f4adfb77f4794' => 
    array (
      0 => 'templates/post.tpl',
      1 => 1777024798,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_69eb3f211d96b3_94224642 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/public/templates';
?><!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статья — <?php echo $_smarty_tpl->getValue('post')['title'];?>
</title>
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
            <h1 class="main-title"><?php echo $_smarty_tpl->getValue('post')['title'];?>
</h1>
            <div class="meta-data">
                <span>Дата публикации: <?php echo $_smarty_tpl->getValue('post')['created_at'];?>
</span>
                <span class="divider">/</span>
                <span>Число просмотров: <?php echo $_smarty_tpl->getValue('post')['views'];?>
</span>
            </div>
        </div>

        <?php if ($_smarty_tpl->getValue('post')['image']) {?>
            <div class="main-photo">
                <img src="img/<?php echo $_smarty_tpl->getValue('post')['image'];?>
" alt="<?php echo $_smarty_tpl->getValue('post')['title'];?>
">
            </div>
        <?php }?>

        <section class="article-text">
            <?php echo $_smarty_tpl->getValue('post')['content'];?>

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
<?php }
}
