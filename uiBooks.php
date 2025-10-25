<!--Will create the UI for managing books,inlcuding search, add, edit, and delete functionalities, when click on one of those, it goes to the respective PHP file-->

<?php
// uiBooks.php - simple navigation for book-related pages in the current folder
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Book Management - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background:#f7f7f7; }
        h1 { margin-bottom: 10px; }
        .grid { display: flex; gap: 12px; flex-wrap: wrap; }
        .card {
            display: block;
            width: 200px;
            padding: 16px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        .card:hover { box-shadow: 0 4px 10px rgba(0,0,0,0.10); }
        .card h2 { margin: 0 0 8px 0; font-size: 16px; }
        .card p { margin: 0; color: #666; font-size: 13px; }
        .note { margin-top: 14px; color: #555; font-size: 13px; }
    </style>
</head>
<body>
    <h1>Book Management</h1>
    <p>Select an action for books (files are expected to be in this folder):</p>

    <div class="grid">
        <a class="card" href="add_books.php">
            <h2>Add Book</h2>
            <p>Create a new book record (add_books.php)</p>
        </a>

        <a class="card" href="list_books.php">
            <h2>View Books</h2>
            <p>Edit an existing book (edit_books.php)</p>
        </a>

        <a class="card" href=".php">
            <h2>View Book</h2>
            <p>View details for a book (viewBook.php)</p>
        </a>

        <a class="card" href="deleteBook.php">
            <h2>Delete Book</h2>
            <p>Remove a book record (deleteBook.php)</p>
        </a>

        <a class="card" href="listBooks.php">
            <h2>List / Search Books</h2>
            <p>Browse or search all books (listBooks.php)</p>
        </a>
    </div>

    <p class="note">If the target files don't exist yet, create them in the same folder as this file (admin/book/) and implement the relevant logic.</p>
</body>
</html>