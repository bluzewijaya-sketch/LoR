<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 360px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
        }
        .info {
            margin-bottom: 20px;
            color: #333;
            line-height: 1.6;
        }
        .book-list {
            text-align: left;
            margin: 0 auto 20px;
            max-width: 280px;
        }
        .book-list li {
            margin-bottom: 8px;
        }
        .button {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            margin-top: 8px;
            cursor: pointer;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Library Dashboard</h2>
        <p class="info">Welcome, <?= isset($user) ? htmlspecialchars($user->name) : 'Member'; ?>!<br>Choose an action below.</p>

        <div class="book-list">
            <h3>Featured books</h3>
            <ul>
                <li>1. The Great Gatsby</li>
                <li>2. To Kill a Mockingbird</li>
                <li>3. 1984</li>
                <li>4. Pride and Prejudice</li>
                <li>5. The Hobbit</li>
            </ul>
        </div>

        <a href="/" class="button">Go Home</a>
        <form action="/logout" method="POST" style="margin-top: 0;">
            <?= csrf_field(); ?>
            <button type="submit" class="button" style="background:#dc3545;">Logout</button>
        </form>
    </div>
</body>
</html>
