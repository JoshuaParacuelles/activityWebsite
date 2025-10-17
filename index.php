<?php
// ...existing code...

require_once 'db.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('Location: index.php');
    exit;
}

// Fetch all books
$result = $conn->query("SELECT * FROM books ORDER BY id");
$books = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; }
        html, body { height: 100%; }

        /* remove page side gutters so container can span full width */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef2f6;
            padding: 14px 12px; /* small page padding; container will span full width */
        }

        /* make container span full width of the viewport */
        .container {
            width:100%;
            max-width: none;
            margin: 0 auto;
            background: #1f262a; /* dark panel */
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 6px 30px rgba(0,0,0,0.2);
            color: #dfe6ea;
        }

        .header {
            background: linear-gradient(90deg,#172027,#24313a);
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header h1 {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .add-btn {
            background: #f9c74f;
            color: #1f262a;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            box-shadow: 0 4px 8px rgba(249,199,79,0.15);
            transition: transform .08s ease, box-shadow .12s ease;
        }

        .add-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(249,199,79,0.18); }

        .table-wrap {
            padding: 18px;
            background: linear-gradient(#12141600,#00000000);
            overflow-x: auto; /* allow horizontal scroll on very small screens */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: transparent;
            color: #cfd8dc;
            min-width: 1100px; /* keep table columns aligned like the image */
        }

        thead th {
            text-align: left;
            font-weight: 700;
            font-size: 13px;
            padding: 14px 12px;
            background: #2b353a;
            color: #e9eef0;
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }

        tbody tr {
            background: linear-gradient(90deg,#15191b,#1b2023);
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }

        tbody td {
            padding: 12px;
            font-size: 13px;
            color: #d0d7da;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: linear-gradient(90deg,#192025,#22272b);
        }

        .price-strike { text-decoration: line-through; color: #97a0a3; margin-right:6px; }

        .actions { display: flex; gap:8px; align-items:center; }

        .btn {
            display:inline-block;
            padding:6px 10px;
            font-size:13px;
            font-weight:700;
            border-radius:5px;
            text-decoration:none;
            color:#fff;
            transition:opacity .12s ease, transform .08s ease;
        }

        .btn:hover { transform: translateY(-1px); opacity:0.95; }

        .btn-show { background: #3498db; color:#fff; }
        .btn-edit { background: #2ecc71; color:#053217; }
        .btn-delete { background: #e74c3c; color:#fff; }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #98a2a6;
            font-size: 15px;
        }

        /* responsive tweaks */
        @media (max-width: 1200px) {
            table { min-width: 1000px; }
        }
        @media (max-width: 900px) {
            table { min-width: 800px; font-size: 12px; }
            thead th:nth-child(4), tbody td:nth-child(4) { display:none; } /* hide language on small */
            .header h1 { font-size: 16px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Book Management</h1>
            <a href="add.php" class="add-btn">Add New Book</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:6%;">List #</th>
                        <th style="width:36%;">Title</th>
                        <th style="width:18%;">Author</th>
                        <th style="width:8%;">Language</th>
                        <th style="width:14%;">Price</th>
                        <th style="width:10%;">Sale Price</th>
                        <th style="width:8%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($books) > 0): ?>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><?= htmlspecialchars($book['id']) ?></td>
                                <td><?= htmlspecialchars($book['title']) ?></td>
                                <td><?= htmlspecialchars($book['author']) ?></td>
                                <td><?= htmlspecialchars($book['language']) ?></td>
                                <td>
                                    <?php if (!empty($book['sale_price'])): ?>
                                        <span class="price-strike">£ <?= number_format($book['price'], 2) ?></span>
                                        <span>£ <?= number_format($book['sale_price'], 2) ?></span>
                                    <?php else: ?>
                                        £ <?= number_format($book['price'], 2) ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($book['sale_price'])): ?>
                                        £ <?= number_format($book['sale_price'], 2) ?>
                                    <?php else: ?>
                                        &mdash;
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="show.php?id=<?= $book['id'] ?>" class="btn btn-show">Show</a>
                                        <a href="edit.php?id=<?= $book['id'] ?>" class="btn btn-edit">Edit</a>
                                        <a href="index.php?delete=<?= $book['id'] ?>" class="btn btn-delete"
                                           onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">No books found. Click "Add New Book" to get started.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
