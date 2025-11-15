<?php
// controllers/BlogController.php

// 1. Підключаємо файл моделі, щоб клас Post був доступний
require_once 'models/Post.php';

class BlogController {
    public function showAllPosts() {
        // 1. Ініціалізація Parsedown
        $parsedown = new Parsedown(); 
        
        // 2. Отримання параметра пошуку з URL
        $query = $_GET['search'] ?? ''; 
        
        // 3. Звернення до моделі за даними (З ВИПРАВЛЕНОЮ ЛОГІКОЮ)
        if (!empty($query)) { 
             // Якщо запит НЕ порожній, шукаємо пости
             $posts = Post::search($query); 
        } else {
             // Якщо запит порожній, отримуємо всі пости
             $posts = Post::getAll();
        }

        // 4. Обробка даних: конвертація Markdown у HTML
        foreach ($posts as $post) {
            $post->content = $parsedown->text($post->content);
        }

        // 5. Передача змінних $posts та $query у подання
        include 'views/postsView.php';
    }
}