<?php
// controllers/BlogController.php
require_once __DIR__ . '/../models/Post.php';
 
class BlogController {
    public function showAllPosts() {
        // Пошуковий запит із форми (метод GET)
        $query = trim($_GET['q'] ?? '');
        $posts = $query === '' ? Post::getAll() : Post::search($query);
 
        // Markdown-парсер у безпечному режимі (HTML у тексті екранується)
        $parsedown = new Parsedown();
        $parsedown->setSafeMode(true);
 
        include __DIR__ . '/../views/postsView.php';
    }
}
