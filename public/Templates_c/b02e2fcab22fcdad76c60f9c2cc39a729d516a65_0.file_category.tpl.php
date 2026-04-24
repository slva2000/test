<?php
/* Smarty version 5.8.0, created on 2026-04-24 09:55:46
  from 'file:templates/category.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_69eb3e22e2e277_32642577',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b02e2fcab22fcdad76c60f9c2cc39a729d516a65' => 
    array (
      0 => 'templates/category.tpl',
      1 => 1777024349,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_69eb3e22e2e277_32642577 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/public/templates';
?><!DOCTYPE html>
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
            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('posts'), 'item');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('item')->value) {
$foreach0DoElse = false;
?>
                <article class="item-post-wide">
                    <div class="info">
                        <h3 class="info-title"><?php echo $_smarty_tpl->getValue('item')['title'];?>
</h3>
                        <div class="date-published">
                            Опубликовано: <?php echo $_smarty_tpl->getValue('item')['created_at'];?>
 | Просмотров: <?php echo $_smarty_tpl->getValue('item')['views'];?>

                        </div>
                        <div class="descr">
                            <?php echo $_smarty_tpl->getValue('item')['short_description'];?>

                        </div>
                        <a href="?page=post&id=<?php echo $_smarty_tpl->getValue('item')['id'];?>
" class="btn-more">Читать полностью</a>
                    </div>
                </article>
                <?php
}
if ($foreach0DoElse) {
?>
                <div class="empty-msg">
                    <p>К сожалению, в данном разделе записей не найдено.</p>
                </div>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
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
<?php }
}
