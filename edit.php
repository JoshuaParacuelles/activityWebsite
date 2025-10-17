<?php
require_once 'db.php';

$error = '';
$book = null;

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $language = trim($_POST['language']);
    $price = trim($_POST['price']);
    $sale_price = trim($_POST['sale_price']);
    
    if (empty($title) || empty($author) || empty($language) || empty($price)) {
        $error = 'Please fill in all required fields';
    } else {
        $stmt = $pdo->prepare("UPDATE books SET title = ?, author = ?, language = ?, price = ?, sale_price = ? WHERE id = ?");
        $stmt->execute([$title, $author, $language, $price, $sale_price ?: null, $id]);
        
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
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
        
        .form-container {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        input:focus {
            outline: none;
            border-color: #2ecc71;
        }
        
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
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
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        
        .required {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Book</h1>
        </div>
        
        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Title <span class="required">*</span></label>
                    <input type="text" name="title" required value="<?= htmlspecialchars($_POST['title'] ?? $book['title']) ?>">
                </div>
                
                <div class="form-group">
                    <label>Author <span class="required">*</span></label>
                    <input type="text" name="author" required value="<?= htmlspecialchars($_POST['author'] ?? $book['author']) ?>">
                </div>
                
                <div class="form-group">
                    <label>Language <span class="required">*</span></label>
                    <input type="text" name="language" required value="<?= htmlspecialchars($_POST['language'] ?? $book['language']) ?>" placeholder="e.g., EN">
                </div>
                
                <div class="form-group">
                    <label>Price <span class="required">*</span></label>
                    <input type="number" name="price" step="0.01" required value="<?= htmlspecialchars($_POST['price'] ?? $book['price']) ?>" placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label>Sale Price</label>
                    <input type="number" name="sale_price" step="0.01" value="<?= htmlspecialchars($_POST['sale_price'] ?? $book['sale_price']) ?>" placeholder="0.00 (Optional)">
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-success">Update Book</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>