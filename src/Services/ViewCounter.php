<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Article;

class ViewCounter
{
    // session-based tracking
    // alternatively, could use cookies or even IP-based
    public function track(int $articleId): bool
    {
        $key = 'viewed_' . $articleId;
        if (!isset($_SESSION[$key])) {
            (new Article())->incrementViews($articleId);
            $_SESSION[$key] = true;
            return true;
        }
        return false;
    }
}
