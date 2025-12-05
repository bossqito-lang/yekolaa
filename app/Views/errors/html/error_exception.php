<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - <?= esc($title) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .error-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .error-header {
            border-bottom: 2px solid #e74c3c;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .error-title {
            color: #e74c3c;
            font-size: 28px;
            margin: 0 0 10px 0;
        }
        .error-message {
            color: #333;
            font-size: 16px;
            margin: 0;
        }
        .error-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            font-family: monospace;
            font-size: 14px;
            overflow-x: auto;
        }
        .back-link {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .back-link:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-header">
            <h1 class="error-title"><?= esc($title) ?></h1>
            <p class="error-message"><?= esc($message) ?></p>
        </div>
        
        <?php if (ENVIRONMENT !== 'production'): ?>
        <div class="error-details">
            <strong>File:</strong> <?= esc($file) ?><br>
            <strong>Line:</strong> <?= esc($line) ?><br>
            <strong>Type:</strong> <?= esc($type) ?>
        </div>
        <?php endif; ?>
        
        <a href="/" class="back-link">Go to Homepage</a>
    </div>
</body>
</html> 