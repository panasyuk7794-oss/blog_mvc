<?php
// models/Post.php
class Post {
    public $title;
    public $content;
    public $date;
 
    public function __construct($title, $content, $date) {
        $this->title = $title;
        $this->content = $content;
        $this->date = $date;
    }
 
    public static function getAll() {
        return [
            new Post("Мій перший пост", "Це **приклад** першого поста в блозі.", "2026-11-20"),
            new Post("MVC у PHP", "MVC — це розділення коду на три частини:\n\n- **Model** — дані\n- **View** — відображення\n- **Controller** — керування", "2026-11-25"),
            new Post("Composer", "*Composer* — менеджер залежностей для PHP. Сайт: [Packagist](https://packagist.org)", "2026-12-01"),
            new Post("GitHub", "GitHub — сервіс для зберігання та спільної роботи над кодом.", "2026-12-02"),
            new Post("Наступний крок", "Далі можна додати пошук, **Markdown** або базу даних.", "2026-12-04"),
        ];
    }
 
    // Пошук постів за назвою (без урахування регістру)
    public static function search($query) {
        return array_values(array_filter(self::getAll(), function ($post) use ($query) {
            return mb_stripos($post->title, $query) !== false;
        }));
    }
}
