<?php
require_once 'db.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// Fetch book data
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Book Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header {
            background: #2c3e50;
            padding: 20px;
            color: white;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }
        
        .details-container {
            padding: 30px;
        }
        
        .detail-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
            color: #2c3e50;
            width: 150px;
            font-size: 14px;
        }
        
        .detail-value {
            color: #34495e;
            flex: 1;
            font-size: 14px;
        }
        
        .price-strike {
            text-decoration: line-through;
            color: #95a5a6;
            margin-right: 10px;
        }
        
        .sale-badge {
            background: #e74c3c;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #ecf0f1;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            text-align: center;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
            flex: 1;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }
        
        .btn-success {
            background: #2ecc71;
            color: white;
            flex: 1;
        }
        
        .btn-success:hover {
            background: #27ae60;
        }
        
        .btn-secondary {
            background: #95a5a6;
            color: white;
            flex: 1;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Book Details</h1>
        </div>
        
        <div class="details-container">
            <div class="detail-row">
                <div class="detail-label">List #:</div>
                <div class="detail-value"><?= htmlspecialchars($book['id']) ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Title:</div>
                <div class="detail-value"><?= htmlspecialchars($book['title']) ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Author:</div>
                <div class="detail-value"><?= htmlspecialchars($book['author']) ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Language:</div>
                <div class="detail-value"><?= htmlspecialchars($book['language']) ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Price:</div>
                <div class="detail-value">
                    <?php if (!empty($book['sale_price'])): ?>
                        <span class="price-strike">£ <?= number_format($book['price'], 2) ?></span>
                    <?php else: ?>
                        £ <?= number_format($book['price'], 2) ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Sale Price:</div>
                <div class="detail-value">
                    <?php if (!empty($book['sale_price'])): ?>
                        £ <?= number_format($book['sale_price'], 2) ?>
                        <span class="sale-badge">ON SALE</span>
                    <?php else: ?>
                        No sale price
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="button-group">
                <a href="index.php" class="btn btn-secondary">Back to List</a>
                <a href="edit.php?id=<?= $book['id'] ?>" class="btn btn-success">Edit</a>
            </div>
        </div>
    </div>
</body>
</html>