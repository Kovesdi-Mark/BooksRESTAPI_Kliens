<?php 

namespace App\Controllers;

use App\Http\ApiRequest;
use App\Views\Books\IndexView;
use App\Views\Books\EditView;
use App\Views\Books\CreateView;
use App\Views\Books\ShowView;

class BooksController
{
    private ApiRequest $api;

    public function __construct()
    {
        $this->api = new ApiRequest();
    }

    public function index() : string
    {
        $books = $this->api->get("/books");
        return (new IndexView($books))->render();
    }

    public function create(): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->post("/books", [
                "title" => $_POST["title"],
                "isbn" => $_POST["isbn"],
                "price" => $_POST["price"],
                "description" => $_POST["description"],
                "cover_url" => $_POST["cover_url"],
                "author_id" => $_POST["author_id"],
                "publisher_id" => $_POST["publisher_id"],
                "category_id" => $_POST["category_id"],
            ]);

            header("Location: /books");
            exit;
        }

        return (new CreateView())->render();
    }

    public function edit(?int $id): string
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->api->put("/books/$id", [
                "title" => $_POST["title"],
                "isbn" => $_POST["isbn"],
                "price" => $_POST["price"],
                "description" => $_POST["description"],
                "cover_url" => $_POST["cover_url"],
                "author_id" => $_POST["author_id"],
                "publisher_id" => $_POST["publisher_id"],
                "category_id" => $_POST["category_id"],
            ]);

            header("Location: /books");
            exit;
        }

        $books = $this->api->get("/counties/$id");
        return (new EditView($books))->render();
    }

    public function delete(?int $id): void
    {
        $this->api->delete("/books/$id");

        header("Location: /books");
        exit;
    }
}
