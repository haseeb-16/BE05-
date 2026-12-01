<?php

class Book
{
    private $id;
    private $title;
    private $author;
    private $isbn;
    private $available;

    // Constructor
    public function __construct($id, $title, $author, $isbn)
    {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->isbn = $isbn;
        $this->available = true;
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getAuthor()
    {
        return $this->author;
    }

    public function getIsbn()
    {
        return $this->isbn;
    }

    public function isAvailable()
    {
        return $this->available;
    }

    // Setters
    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function setAuthor($author)
    {
        $this->author = $author;
    }

    public function setIsbn($isbn)
    {
        $this->isbn = $isbn;
    }

    // Issue a book
    public function issue()
    {
        if ($this->available) {
            $this->available = false;
            return true;
        }

        return false;
    }

    // Return a book
    public function returnBook()
    {
        if (!$this->available) {
            $this->available = true;
            return true;
        }

        return false;
    }
}
