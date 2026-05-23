<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\DatabaseConnection;
use App\Services\ImageGenerator;

$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
    }
}

$pdo = DatabaseConnection::create();

echo "Seeding database...\n";

$dbName = $_ENV['DB_NAME'] ?? 'blog';
$stmt = $pdo->prepare(
    'SELECT TABLE_NAME FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = ?'
);
$stmt->execute([$dbName]);
$existingTables = array_map(fn($t) => $t['TABLE_NAME'], $stmt->fetchAll());

if (!in_array('categories', $existingTables, true)) {
    echo "Tables not found. Running migrations...\n";
    $migration = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($migration);
    echo "  Migration completed.\n";
}

$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec('TRUNCATE TABLE article_category');
$pdo->exec('TRUNCATE TABLE articles');
$pdo->exec('TRUNCATE TABLE categories');
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

$categories = [
    ['name' => 'Technology',  'slug' => 'technology',  'description' => 'Hardware, software, and emerging tech trends.'],
    ['name' => 'Programming', 'slug' => 'programming', 'description' => 'Tutorials, patterns, and best practices.'],
    ['name' => 'DevOps',      'slug' => 'devops',      'description' => 'Infrastructure, CI/CD, and deployment strategies.'],
    ['name' => 'Design',      'slug' => 'design',      'description' => 'UI/UX principles and web design trends.'],
    ['name' => 'Career',      'slug' => 'career',      'description' => 'Tips and advice for IT professionals.'],
];

$insertCat = $pdo->prepare(
    'INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)'
);
$categoryIds = [];
foreach ($categories as $cat) {
    $insertCat->execute($cat);
    $categoryIds[] = (int) $pdo->lastInsertId();
}
echo "  Inserted " . count($categoryIds) . " categories.\n";

$articleData = [
    ['title' => 'Getting Started with Docker Compose', 'tags' => [2, 2]],
    ['title' => 'Understanding PHP 8 Fibers',          'tags' => [1, 1]],
    ['title' => 'MySQL Index Strategies for Large Datasets', 'tags' => [0, 2]],
    ['title' => 'SCSS Best Practices in 2024',         'tags' => [3, 3]],
    ['title' => 'How to Land Your First DevOps Role',  'tags' => [2, 4]],
    ['title' => 'RESTful API Design Principles',       'tags' => [1, 2]],
    ['title' => 'Building a CI/CD Pipeline with GitHub Actions', 'tags' => [2, 1]],
    ['title' => 'Atomic Design for Component Libraries', 'tags' => [3, 1]],
    ['title' => 'PostgreSQL vs MySQL: When to Choose Which', 'tags' => [0, 2]],
    ['title' => 'Freelancing as a Developer: What I Learned', 'tags' => [4, 4]],
    ['title' => 'Introduction to Kubernetes',          'tags' => [2, 0]],
    ['title' => 'PHP Design Patterns You Actually Use', 'tags' => [1, 1]],
    ['title' => 'Responsive Typography with CSS Clamp', 'tags' => [3, 1]],
    ['title' => 'Career Roadmap: From Junior to Senior', 'tags' => [4, 1]],
    ['title' => 'Nginx Configuration for PHP Applications', 'tags' => [2, 0]],
    ['title' => 'SQL Window Functions Explained',      'tags' => [1, 2]],
    ['title' => 'The Psychology of Good UI',           'tags' => [3, 4]],
    ['title' => 'Open Source Contributions: A Starter Guide', 'tags' => [4, 1]],
    ['title' => 'Redis for Session Storage and Caching', 'tags' => [0, 2]],
    ['title' => 'Writing Clean Code in PHP',           'tags' => [1, 1]],
    ['title' => 'Dark Mode Design Considerations',     'tags' => [3, 3]],
    ['title' => 'Container Security Best Practices',   'tags' => [2, 0]],
    ['title' => 'Negotiating Your Salary as a Developer', 'tags' => [4, 4]],
    ['title' => 'Understanding TCP/IP for Developers', 'tags' => [0, 2]],
    ['title' => 'Smarty Template Engine Deep Dive',    'tags' => [1, 2]],
];

$descTemplates = [
    'A comprehensive guide covering %s from first principles to production-ready implementation.',
    'Explore %s with practical examples and real-world use cases you can apply today.',
    'Everything you need to know about %s — concise, opinionated, and battle-tested.',
    'A deep dive into %s that will change how you approach this topic.',
    'Learn %s the right way, avoiding common pitfalls that trip up most developers.',
];

$bodyParagraphs = [
    "Getting started is always the hardest part. Once you understand the core concepts, everything else falls into place naturally. This guide walks you through the fundamentals step by step.",
    "The ecosystem around this topic has matured significantly over the past few years. Tools that once required expert knowledge are now accessible to developers at every level.",
    "Performance matters. Whether you are building for thousands of users or millions, the principles remain the same: measure first, optimise second, and always keep your baseline metrics.",
    "Security should never be an afterthought. Every decision you make in the architecture phase has downstream implications for the safety of your users and your system.",
    "Documentation is a first-class citizen in any professional codebase. Future-you will thank present-you for writing things down while they are still fresh.",
    "Testing gives you the confidence to refactor, extend, and ship. Without it, every change carries hidden risk. Start small, stay consistent, and watch your test suite become an asset rather than a burden.",
    "The community around open-source software is one of its greatest strengths. Contributing even small improvements builds experience, reputation, and meaningful connections in the industry.",
];

$uploadsDir = __DIR__ . '/../public/assets/uploads';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0755, true);
}

$insertArticle = $pdo->prepare(
    'INSERT INTO articles (title, slug, description, body, image, views_count, created_at)
     VALUES (:title, :slug, :description, :body, :image, :views_count, :created_at)'
);
$insertPivot = $pdo->prepare(
    'INSERT INTO article_category (article_id, category_id) VALUES (:article_id, :category_id)'
);

$imageGen = new ImageGenerator();
$insertedArticleIds = [];

foreach ($articleData as $i => $data) {
    $slug        = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $data['title']));
    $slug        = trim($slug, '-') . '-' . ($i + 1);
    $desc        = sprintf($descTemplates[$i % count($descTemplates)], strtolower($data['title']));
    $body        = implode("\n\n", array_slice($bodyParagraphs, $i % 3, 4));
    $views       = random_int(0, 4800);
    $daysAgo     = random_int(1, 90);
    $createdAt   = date('Y-m-d H:i:s', strtotime("-{$daysAgo} days"));

    $filename = $slug . '.jpg';
    $imageGen->generate($uploadsDir . '/' . $filename, $data['title'], $i);

    $insertArticle->execute([
        ':title'       => $data['title'],
        ':slug'        => $slug,
        ':description' => $desc,
        ':body'        => $body,
        ':image'       => $filename,
        ':views_count' => $views,
        ':created_at'  => $createdAt,
    ]);

    $articleId = (int) $pdo->lastInsertId();
    $insertedArticleIds[] = $articleId;

    $usedCats = [];
    foreach ($data['tags'] as $catIdx) {
        $catId = $categoryIds[$catIdx];
        if (!in_array($catId, $usedCats, true)) {
            $insertPivot->execute([':article_id' => $articleId, ':category_id' => $catId]);
            $usedCats[] = $catId;
        }
    }
}

echo "  Inserted " . count($insertedArticleIds) . " articles with images.\n";
echo "Done!\n";
