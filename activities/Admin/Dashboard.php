<?php

namespace Admin;

use database\Database;

class Dashboard extends Admin
{
    public function index()
    {
        $db = new Database;

        $categoryCount = $db
            ->select("SELECT COUNT(*) FROM categories")
            ->fetchColumn();

        $userCount = $db
            ->select("SELECT COUNT(*) FROM users WHERE permission='user'")
            ->fetchColumn();

        $adminCount = $db
            ->select("SELECT COUNT(*) FROM users WHERE permission='admin'")
            ->fetchColumn();

        $totalUserCount = $userCount + $adminCount;

        $postCount = $db
            ->select("SELECT COUNT(*) FROM posts")
            ->fetchColumn();

        $postViews = $db
            ->select("SELECT SUM(view) FROM posts")
            ->fetchColumn() ?? 0;

        $commentCount = $db
            ->select("SELECT COUNT(*) FROM comments")
            ->fetchColumn();

        $unseenComment = $db
            ->select("SELECT COUNT(*) FROM comments WHERE status='unseen'")
            ->fetchColumn();

        $approvedComment = $db
            ->select("SELECT COUNT(*) FROM comments WHERE status='approved'")
            ->fetchColumn();

        require_once BASE_PATH . '/template/admin/dashboard/index.php';
    }
}
