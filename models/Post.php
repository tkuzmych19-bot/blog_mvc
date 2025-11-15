<?php
// models/Post.php

class Post {
    public $title;
    public $content;
    public $date;

    public function __construct($title, $content, $date = null) {
        $this->title = $title;
        $this->content = $content;
        $this->date = $date ?? date('d.m.Y'); 
    }

    public static function getAll() {
        return [
            new Post("Мій перший пост", "Це **перший Markdown-пост** у блозі.", "10.11.2025"),
            new Post("MVC у PHP", "MVC — це поділ на **Model**, **View**, **Controller**."),
            new Post("Composer", "Composer — це _менеджер залежностей_ для РНР."),
            new Post("GitHub", "GitHub — сервіс для зберігання та спільної роботи над кодом."),
            new Post("Наступний крок", "Далі можна додати _базу даних_ або **CRUD**.")
        ];
    }

    public static function search($query) {
        $all = self::getAll();
        $filtered = [];
        $query = strtolower($query);

        foreach ($all as $post) {
            if (stripos($post->title, $query) !== false) {
                $filtered[] = $post;
            }
        }
        return $filtered;
    }
}
