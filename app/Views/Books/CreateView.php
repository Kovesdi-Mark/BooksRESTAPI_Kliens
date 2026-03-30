<?php

namespace App\Views\Counties;

use App\Views\Layout\LayoutView;

class CreateView
{
    public function render(): string
    {
        $content = <<<HTML
        <h1>Új könyv létrehozása</h1>

        <form method="post" action="/books/create" class="form">

            <label for="title">Könyv címe</label>
            <input type="text" id="title" name="title" required>

            <br><br>

            <button type="submit" class="btn btn-primary">Mentés</button>
            <a href="/books" class="btn btn-secondary">Mégse</a>

        </form>
        HTML;

        return (new LayoutView($content, "Új megye"))->render();
    }
}