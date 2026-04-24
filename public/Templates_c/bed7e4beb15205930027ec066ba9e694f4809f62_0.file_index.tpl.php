<?php
/* Smarty version 5.8.0, created on 2026-04-24 09:50:36
  from 'file:templates/index.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_69eb3cec3d14a8_96122748',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bed7e4beb15205930027ec066ba9e694f4809f62' => 
    array (
      0 => 'templates/index.tpl',
      1 => 1777024195,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_69eb3cec3d14a8_96122748 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/public/templates';
?><!DOCTYPE html>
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
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('categories'), 'category');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('category')->value) {
$foreach0DoElse = false;
?>
        <section class="category-block">
            <header class="category-header">
                <h2 class="title"><?php echo mb_strtoupper((string) $_smarty_tpl->getValue('category')['name'] ?? '', 'UTF-8');?>
</h2>
                <a href="?page=category&id=<?php echo $_smarty_tpl->getValue('category')['id'];?>
" class="link-all">Перейти в раздел</a>
            </header>

            <div class="items-list">
                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('category')['posts'], 'item');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('item')->value) {
$foreach1DoElse = false;
?>
                    <div class="item-post">
                        <div class="preview">
                            <img src="img/<?php echo $_smarty_tpl->getValue('item')['image'];?>
" alt="photo">
                        </div>
                        <div class="info">
                            <h3 class="info-title"><?php echo $_smarty_tpl->getValue('item')['title'];?>
</h3>
                            <div class="date-published"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('item')['created_at'],"%d.%m.%Y");?>
</div>
                            <div class="descr">
                                <?php echo $_smarty_tpl->getValue('item')['short_description'];?>

                            </div>
                            <a href="?page=post&id=<?php echo $_smarty_tpl->getValue('item')['id'];?>
" class="btn-more">Открыть статью</a>
                        </div>
                    </div>
                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
            </div>
        </section>
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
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
