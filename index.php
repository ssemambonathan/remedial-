<?php
// Load and parse XML file
$xml = simplexml_load_file('data.xml') or die('Error: Cannot load XML file.');

// Get search query from URL parameter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Filter books based on search term (title or author)
$filtered_books = [];
foreach ($xml->book as $book) {
    if (empty($search)) {
        $filtered_books[] = $book;
    } else {
        $title = strtolower($book->title);
        $author = strtolower($book->author);
        $search_lower = strtolower($search);
        if (strpos($title, $search_lower) !== false || strpos($author, $search_lower) !== false) {
            $filtered_books[] = $book;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Catalog – PHP + XML</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📚 Book Catalog</h1>

        <!-- Search form -->
        <form method="get" action="">
            <input type="text" name="search" placeholder="Search by title or author..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
            <?php if (!empty($search)): ?>
                <a href="index.php">Clear</a>
            <?php endif; ?>
        </form>

        <!-- Display book list -->
        <?php if (count($filtered_books) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>Price (USD)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filtered_books as $book): ?>
                        <tr>
                            <td><?= htmlspecialchars($book->title) ?></td>
                            <td><?= htmlspecialchars($book->author) ?></td>
                            <td><?= htmlspecialchars($book->year) ?></td>
                            <td>$<?= number_format((float)$book->price, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-results">No books found matching “<?= htmlspecialchars($search) ?>”.</p>
        <?php endif; ?>
    </div>
</body>
</html>