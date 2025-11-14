<?php

class Post {
    public $title;
    public $content;
    public $date;

    public function __construct($title, $content, $date = null) {
        $this->title = $title;
        $this->content = $content;
        $this->date = $date ?: date('d.m.Y');
    }

    public static function getAll() {
        return [
            new Post("Мій перший пост", "Це приклад першого поста в блозі."),
            new Post("MVC у PHP", "MVC це розділення коду на Model, View і Controller."),
            new Post("Composer", "Composer це менеджер залежностей у PHP."),
            new Post("GitHub", "GitHub використовується для зберігання і спільної роботи над кодом."),
            new Post("Наступні кроки", "Далі можна додати базу даних, авторизацію, коментарі.")
        ];
    }
}
