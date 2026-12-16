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

        $mostViewedPosts = $db
            ->select("SELECT * FROM posts ORDER BY view DESC LIMIT 5")
            ->fetchAll();

        $mostCommentedPosts = $db
            ->select("SELECT p.id post_id, p.title post_title, COUNT(post_id) comment_count 
                    FROM posts p LEFT JOIN comments c ON p.id=c.post_id
                    GROUP BY post_id
                    ORDER BY comment_count DESC
                    LIMIT 5")
            ->fetchAll();

        $lastComments = $db
            ->select("SELECT c.id comment_id, u.username, c.comment, c.status
                    FROM comments c JOIN users u ON c.user_id=u.id
                    LIMIT 5")
            ->fetchAll();

        $this->template(
            'admin.dashboard.index',
            compact(
                'categoryCount',
                'userCount',
                'adminCount',
                'totalUserCount',
                'postCount',
                'postViews',
                'commentCount',
                'unseenComment',
                'approvedComment',
                'mostViewedPosts',
                'mostCommentedPosts',
                'lastComments'
            )
        );
    }
}
