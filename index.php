<?php

// Load classes before starting the session
require_once __DIR__ . "/classes/Book.php";
require_once __DIR__ . "/classes/Member.php";
require_once __DIR__ . "/classes/PremiumMember.php";
require_once __DIR__ . "/classes/Library.php";

session_start();

// Safely display values
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// Create or retrieve library object
if (!isset($_SESSION["library"])) {

    $library = new Library();

    // Sample books
    $library->addBook(new Book("B001", "Clean Code", "Robert Martin", "9780132350884"));

    $library->addBook(new Book("B002", "The Pragmatic Programmer", "David Thomas", "9780135957059"));

    $library->addBook(new Book("B003", "Introduction to Algorithms", "Thomas Cormen", "9780262046305"));

    $library->addBook(new Book("B004", "PHP and MySQL Web Development", "Luke Welling", "9780133038550"));

    // Sample members
    $library->registerMember(
        new Member("M001", "Alex Morgan", "alex@example.com", "MEM001")
    );

    $library->registerMember(
        new PremiumMember("M002", "Sarah Johnson", "sarah@example.com", "MEM002")
    );

    $_SESSION["library"] = $library;
}

$library = $_SESSION["library"];

$message = $_SESSION["message"] ?? "";
$messageType = $_SESSION["message_type"] ?? "success";

unset($_SESSION["message"], $_SESSION["message_type"]);

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    switch ($action) {

        // Add a book
        case "add_book":

            $title = trim($_POST["title"] ?? "");
            $author = trim($_POST["author"] ?? "");
            $isbn = trim($_POST["isbn"] ?? "");

            if ($title === "" || $author === "" || $isbn === "") {

                $message = "All book fields are required.";
                $messageType = "error";

            } else {

                $book = new Book(
                    uniqid("B"),
                    $title,
                    $author,
                    $isbn
                );

                if ($library->addBook($book)) {
                    $message = "Book added successfully.";
                } else {
                    $message = "A book with this ID or ISBN already exists.";
                    $messageType = "error";
                }
            }

            break;

        // Register a member
        case "register_member":

            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $type = $_POST["member_type"] ?? "";

            if (
                $name === "" ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                !in_array($type, ["Regular", "Premium"], true)
            ) {

                $message = "Please enter valid member information.";
                $messageType = "error";

            } else {

                $id = uniqid("M");
                $membershipNumber = uniqid("MEM");

                if ($type === "Premium") {

                    $member = new PremiumMember(
                        $id,
                        $name,
                        $email,
                        $membershipNumber
                    );

                } else {

                    $member = new Member(
                        $id,
                        $name,
                        $email,
                        $membershipNumber
                    );
                }

                if ($library->registerMember($member)) {
                    $message = "Member registered successfully.";
                } else {
                    $message = "This member already exists.";
                    $messageType = "error";
                }
            }

            break;

        // Issue a book
        case "issue_book":

            $bookId = $_POST["book_id"] ?? "";
            $memberId = $_POST["member_id"] ?? "";

            if ($bookId === "" || $memberId === "") {

                $message = "Please select a book and a member.";
                $messageType = "error";

            } else {

                $message = $library->issueBook($bookId, $memberId);

                if (strpos($message, "successfully") === false) {
                    $messageType = "error";
                }
            }

            break;

        // Return a book
        case "return_book":

            $bookId = $_POST["book_id"] ?? "";

            $message = $library->returnBook($bookId);

            if (strpos($message, "successfully") === false) {
                $messageType = "error";
            }

            break;

        default:

            $message = "Invalid action.";
            $messageType = "error";
    }

    // Save updated library object
    $_SESSION["library"] = $library;

    // Store temporary message
    $_SESSION["message"] = $message;
    $_SESSION["message_type"] = $messageType;

    // Redirect after POST
    header("Location: index.php");
    exit;
}

// Retrieve books and members
$books = $library->getAllBooks();
$availableBooks = $library->getAvailableBooks();
$issuedBooks = $library->getIssuedBooks();
$members = $library->getAllMembers();

// Search functionality
$search = trim($_GET["search"] ?? "");

$searchResults = $search !== ""
    ? $library->searchBook($search)
    : $books;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Library Management System</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <header>
        <h1>Library Management System</h1>
        <p>Manage books, members, and book transactions.</p>
    </header>

    <?php if ($message !== ""): ?>

        <div class="message <?= e($messageType) ?>">
            <?= e($message) ?>
        </div>

    <?php endif; ?>

    <!-- Dashboard statistics -->

    <section class="stats">

        <div class="stat-card">
            <h3>Total Books</h3>
            <p><?= count($books) ?></p>
        </div>

        <div class="stat-card">
            <h3>Available Books</h3>
            <p><?= count($availableBooks) ?></p>
        </div>

        <div class="stat-card">
            <h3>Issued Books</h3>
            <p><?= count($issuedBooks) ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Members</h3>
            <p><?= count($members) ?></p>
        </div>

    </section>

    <!-- Add book form -->

    <section class="panel">

        <h2>Add New Book</h2>

        <form method="POST">

            <input type="hidden" name="action" value="add_book">

            <label>Book Title</label>
            <input type="text" name="title" maxlength="150" required>

            <label>Author</label>
            <input type="text" name="author" maxlength="100" required>

            <label>ISBN</label>
            <input type="text" name="isbn" maxlength="30" required>

            <button type="submit">Add Book</button>

        </form>

    </section>

    <!-- Register member form -->

    <section class="panel">

        <h2>Register New Member</h2>

        <form method="POST">

            <input type="hidden" name="action" value="register_member">

            <label>Full Name</label>
            <input type="text" name="name" maxlength="100" required>

            <label>Email Address</label>
            <input type="email" name="email" required>

            <label>Membership Type</label>

            <select name="member_type" required>
                <option value="Regular">Regular Member</option>
                <option value="Premium">Premium Member</option>
            </select>

            <button type="submit">Register Member</button>

        </form>

    </section>

    <!-- Issue book form -->

    <section class="panel">

        <h2>Issue a Book</h2>

        <form method="POST">

            <input type="hidden" name="action" value="issue_book">

            <label>Select Available Book</label>

            <select name="book_id" required>

                <option value="">Choose a book</option>

                <?php foreach ($availableBooks as $book): ?>

                    <option value="<?= e($book->getId()) ?>">
                        <?= e($book->getTitle()) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Select Member</label>

            <select name="member_id" required>

                <option value="">Choose a member</option>

                <?php foreach ($members as $member): ?>

                    <option value="<?= e($member->getId()) ?>">
                        <?= e($member->getName()) ?>
                        (<?= e($member->getMemberType()) ?>)
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Issue Book</button>

        </form>

    </section>

    <!-- Search books -->

    <section class="panel">

        <h2>Search Books</h2>

        <form method="GET">

            <input
                type="text"
                name="search"
                placeholder="Search by title, author, ISBN, or ID"
                value="<?= e($search) ?>"
            >

            <button type="submit">Search</button>

            <a href="index.php" class="secondary-button">Clear</a>

        </form>

    </section>

    <!-- All books -->

    <section class="panel">

        <h2>All Books</h2>

        <?php if (empty($searchResults)): ?>

            <p>No books found.</p>

        <?php else: ?>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($searchResults as $book): ?>

                            <tr>

                                <td><?= e($book->getId()) ?></td>

                                <td><?= e($book->getTitle()) ?></td>

                                <td><?= e($book->getAuthor()) ?></td>

                                <td><?= e($book->getIsbn()) ?></td>

                                <td>

                                    <?php if ($book->isAvailable()): ?>

                                        <span class="available">Available</span>

                                    <?php else: ?>

                                        <span class="issued">Issued</span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

    <!-- Issued books and return operations -->

    <section class="panel">

        <h2>Issued Books</h2>

        <?php if (empty($issuedBooks)): ?>

            <p>No books have been issued.</p>

        <?php else: ?>

            <?php foreach ($issuedBooks as $book): ?>

                <div class="issued-item">

                    <div>
                        <strong><?= e($book->getTitle()) ?></strong>
                        <p><?= e($book->getAuthor()) ?></p>
                    </div>

                    <form method="POST">

                        <input type="hidden" name="action" value="return_book">

                        <input
                            type="hidden"
                            name="book_id"
                            value="<?= e($book->getId()) ?>"
                        >

                        <button type="submit" class="return-button">
                            Return Book
                        </button>

                    </form>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <!-- Members list -->

    <section class="panel">

        <h2>Registered Members</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Membership Number</th>
                        <th>Type</th>
                        <th>Borrow Limit</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($members as $member): ?>

                        <tr>

                            <td><?= e($member->getName()) ?></td>

                            <td><?= e($member->getEmail()) ?></td>

                            <td><?= e($member->getMembershipNumber()) ?></td>

                            <td><?= e($member->getMemberType()) ?></td>

                            <td><?= e($member->getBorrowLimit()) ?></td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

    <footer>
        &copy; <?= date("Y") ?> Library Management System
    </footer>

</div>

</body>
</html>
