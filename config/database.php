<?php

return [
    'host'    => $_ENV['DB_HOST'] ?? 'mysql',
    'port'    => $_ENV['DB_PORT'] ?? '3306',
    'name'    => $_ENV['DB_NAME'] ?? 'blog',
    'user'    => $_ENV['DB_USER'] ?? 'blog_user',
    'pass'    => $_ENV['DB_PASS'] ?? 'blog_secret',
];