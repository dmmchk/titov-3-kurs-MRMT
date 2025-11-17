<?php
class Book {
    public $title;
    public $author;
    public $pages;
    public $currentPage = 0;

    public function __construct($title, $author, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->pages = $pages;
    }

    public function read($pagesToRead) {
    $this->currentPage += $pagesToRead;

    if ($this->currentPage > $this->pages) {
        $this->currentPage = $this->pages;
    } 

    }
    public function getProgress() {
    return "Прочитано" . round(($this->currentPage / $this->pages) * 100) . "%";
    }

    public function getInfo() {
        return $this->title . " - " . $this->author . ", " . $this->page . " страница";
    }

}    

$book = new Book("Война и мир", "Л. Толстой", 1000);
echo $book->getInfo();

$book->read(250);
echo $book->getProgress();
?>