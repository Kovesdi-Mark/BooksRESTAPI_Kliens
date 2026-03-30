<?php

namespace App\Views\Counties;

use App\Views\Layout\LayoutView;

class EditView
{
    public function __construct(private array $book) {}

    public function render(): string
    {
        $book = $this->book['entity'];
        $id = $book["id"];
        $title = htmlspecialchars($book["title"]);

        $content = <<<HTML
        <h1>Könyv módosítása</h1>

        <form method="post" action="/books/edit/{$id}" class="form">

            <label for="title">Könyv címe</label>
            <input type="text" id="title" name="title" value="{$title}" required>

            <br><br>

            <button type="submit" class="btn btn-primary">Mentés</button>
            <a href="/books" class="btn btn-secondary">Mégse</a>

        </form>
        HTML;

        return (new LayoutView($content, "Könyv módosítása"))->render();
    }
}