<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

$view = new \Smarty\Smarty();
$view->setCaching(0);
$view->setTemplateDir(__DIR__ . '/../Templates');
$view->setCompileDir(__DIR__ . '/../Templates_c');

$app = new App\classes\Blog($db);

// Определяем текущее действие
$action = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($action) {
    case 'home':
        $allData = $app->getCategoriesWithPosts();
        $view->assign('categories', $allData);
        $view->display('templates/index.tpl');
        break;

    case 'category':
        $catId = (int)$_GET['id'];
        $orderBy = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';

        $currentCat = $db->query("SELECT * FROM categories WHERE id = " . $catId)->fetch();
        $catPosts = $app->getCategoryPosts($catId, $orderBy);

        $view->assign('category', $currentCat);
        $view->assign('posts', $catPosts);
        $view->display('templates/category.tpl');
        break;

    case 'post':
        $postId = (int)$_GET['id'];
        $singlePost = $app->getPost($postId);

        $view->assign('post', $singlePost);
        $view->display('templates/post.tpl');
        break;

    default:
        // Если страница не найдена, можно редиректнуть на главную
        header("Location: index.php?page=home");
        break;
}
