<?php
namespace App\classes;

class Blog {
    private \PDO $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getCategoriesWithPosts($limit = 3) {
        $categories = $this->db->query("SELECT * FROM categories")->fetchAll();
        foreach ($categories as &$cat) {
            $stmt = $this->db->prepare("SELECT p.* FROM posts p JOIN post_categories pc ON p.id = pc.post_id WHERE pc.category_id = ? ORDER BY p.created_at DESC LIMIT ?");
            $stmt->execute([$cat['id'], $limit]);
            $cat['posts'] = $stmt->fetchAll();
        }
        return array_filter($categories, fn($c) => !empty($c['posts']));
    }

    public function getCategoryPosts($catId, $sort = 'created_at', $offset = 0, $limit = 10) {
        $allowedSort = ['created_at', 'views'];
        $sort = in_array($sort, $allowedSort) ? $sort : 'created_at';

        $stmt = $this->db->prepare("
            SELECT p.* FROM posts p 
            JOIN post_categories pc ON p.id = pc.post_id 
            WHERE pc.category_id = ? 
            ORDER BY $sort DESC LIMIT ? OFFSET ?");
        $stmt->execute([$catId, $limit, $offset]);
        return $stmt->fetchAll();
    }

    public function getPost($id) {
        // Увеличиваем просмотры
        $this->db->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$id]);

        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $post = $stmt->fetch();

        if ($post) {
            $stmt = $this->db->prepare("
                SELECT p.* FROM posts p 
                JOIN post_categories pc ON p.id = pc.post_id 
                WHERE pc.category_id IN (SELECT category_id FROM post_categories WHERE post_id = ?)
                AND p.id != ? LIMIT 3");
            $stmt->execute([$id, $id]);
            $post['related'] = $stmt->fetchAll();
        }
        return $post;
    }
}