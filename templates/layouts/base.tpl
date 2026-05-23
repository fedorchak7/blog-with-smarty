<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$pageTitle|default:'Blog'|escape}</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="/" class="nav__logo">DevBlog</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            {block name="content"}{/block}
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {$currentYear} DevBlog. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
