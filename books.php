<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Community Library - Available Books</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <!-- Top Division (Header) -->
        <div class="top-division">
            <nav>
                <a href="index.html">Home</a>
                <a href="books.php" class="active">Available Books</a>
                <a href="borrow.html">Borrow</a>
            </nav>
        </div>
        <!-- Information Division -->
        <div class="info-division">
            <h1>Available Books</h1>
            <table class="books-table">
                <tr>
                    <th>Book ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Status</th>
                </tr>
                <?php
                require_once 'db.php';

                $stmt = $pdo->query("SELECT id, title, author, status FROM books ORDER BY id ASC");

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </body>
</html>
