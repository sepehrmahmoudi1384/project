<?php

namespace Admin;

class Dashboard extends Admin
{
    public function index()
    {
        $categoryCount = $this->db
            ->select("SELECT COUNT(*) FROM categories")
            ->fetchColumn();

        $userCount = $this->db
            ->select("SELECT COUNT(*) FROM users WHERE permission='user'")
            ->fetchColumn();

        $adminCount = $this->db
            ->select("SELECT COUNT(*) FROM users WHERE permission='admin'")
            ->fetchColumn();

        $totalUserCount = $userCount + $adminCount;

        $postCount = $this->db
            ->select("SELECT COUNT(*) FROM posts")
            ->fetchColumn();

        $postViews = $this->db
            ->select("SELECT SUM(view) FROM posts")
            ->fetchColumn() ?? 0;

        $commentCount = $this->db
            ->select("SELECT COUNT(*) FROM comments")
            ->fetchColumn();

        $unseenComment = $this->db
            ->select("SELECT COUNT(*) FROM comments WHERE status='unseen'")
            ->fetchColumn();

        $approvedComment = $this->db
            ->select("SELECT COUNT(*) FROM comments WHERE status='approved'")
            ->fetchColumn();

        $mostViewedPosts = $this->db
            ->select("SELECT * FROM posts ORDER BY view DESC LIMIT 5")
            ->fetchAll();

        $mostCommentedPosts = $this->db
            ->select("SELECT p.id post_id, p.title post_title, COUNT(post_id) comment_count 
                    FROM posts p LEFT JOIN comments c ON p.id=c.post_id
                    GROUP BY post_id
                    ORDER BY comment_count DESC
                    LIMIT 5")
            ->fetchAll();

        $lastComments = $this->db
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
