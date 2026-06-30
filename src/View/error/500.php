<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server exception</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>500 - Internal server error</h2>
            <p><?= $exception->getMessage() ?></p>
            <a href="/" class="btn-back" style="text-decoration: none">
                ← Back to main page
            </a>
        </div>
    </div>
</body>
</html>