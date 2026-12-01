<?php

require_once __DIR__ . "/Book.php";
require_once __DIR__ . "/Member.php";
require_once __DIR__ . "/PremiumMember.php";

class Library
{
    private $books = [];
    private $members = [];
    private $issuedBooks = [];

    // Add a book
    public function addBook(Book $book)
    {
        foreach ($this->books as $existingBook) {
            if (
                $existingBook->getId() === $book->getId() ||
                $existingBook->getIsbn() === $book->getIsbn()
            ) {
                return false;
            }
        }

        $this->books[] = $book;

        return true;
    }

    // Display all books
    public function getAllBooks()
    {
        return $this->books;
    }

    // Get available books
    public function getAvailableBooks()
    {
        return array_filter($this->books, function ($book) {
            return $book->isAvailable();
        });
    }

    // Get issued books
    public function getIssuedBooks()
    {
        return array_filter($this->books, function ($book) {
            return !$book->isAvailable();
        });
    }

    // Register a member
    public function registerMember(Member $member)
    {
        foreach ($this->members as $existingMember) {
            if (
                $existingMember->getId() === $member->getId() ||
                $existingMember->getEmail() === $member->getEmail() ||
                $existingMember->getMembershipNumber() === $member->getMembershipNumber()
            ) {
                return false;
            }
        }

        $this->members[] = $member;

        return true;
    }

    // Get all members
    public function getAllMembers()
    {
        return $this->members;
    }

    // Find a book by ID
    public function findBook($id)
    {
        foreach ($this->books as $book) {
            if ($book->getId() === $id) {
                return $book;
            }
        }

        return null;
    }

    // Search books by title, author, ISBN, or ID
    public function searchBook($keyword)
    {
        $results = [];

        $keyword = strtolower(trim($keyword));

        foreach ($this->books as $book) {

            $searchable = strtolower(
                $book->getId() . " " .
                $book->getTitle() . " " .
                $book->getAuthor() . " " .
                $book->getIsbn()
            );

            if (strpos($searchable, $keyword) !== false) {
                $results[] = $book;
            }
        }

        return $results;
    }

    // Find a member by ID
    public function findMember($id)
    {
        foreach ($this->members as $member) {
            if ($member->getId() === $id) {
                return $member;
            }
        }

        return null;
    }

    // Count books issued to a member
    private function countIssuedToMember($memberId)
    {
        $count = 0;

        foreach ($this->issuedBooks as $issuedMemberId) {
            if ($issuedMemberId === $memberId) {
                $count++;
            }
        }

        return $count;
    }

    // Issue a book
    public function issueBook($bookId, $memberId)
    {
        $book = $this->findBook($bookId);
        $member = $this->findMember($memberId);

        if (!$book || !$member) {
            return "Book or member not found.";
        }

        if (!$book->isAvailable()) {
            return "This book is already issued.";
        }

        if (
            $this->countIssuedToMember($memberId)
            >= $member->getBorrowLimit()
        ) {
            return "Member has reached their borrowing limit.";
        }

        $book->issue();

        $this->issuedBooks[$bookId] = $memberId;

        return "Book issued successfully to " . $member->getName() . ".";
    }

    // Return a book
    public function returnBook($bookId)
    {
        $book = $this->findBook($bookId);

        if (!$book) {
            return "Book not found.";
        }

        if ($book->isAvailable()) {
            return "This book has not been issued.";
        }

        $book->returnBook();

        unset($this->issuedBooks[$bookId]);

        return "Book returned successfully.";
    }
}
