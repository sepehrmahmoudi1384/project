<?php

namespace App;

use database\Database;
use traits\Redirect;
use traits\Template;

class Home
{
    use Redirect, Template;

    public function __construct(private Database $db) {}

    public function index()
    {
        $settings = $this->db
            ->select('SELECT * FROM settings')
            ->fetch();

        $menus = $this->db
            ->select('SELECT * FROM menus WHERE parent_id IS NULL')
            ->fetchAll();

        $topSelectedPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                WHERE selected=2
                ORDER BY created_at DESC
                LIMIT 3"
            )->fetchAll();

        $breakingNews = $this->db
            ->select("SELECT * FROM posts WHERE breaking_news=2 ORDER BY created_at LIMIT 1")
            ->fetch();

        $latestPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                ORDER BY created_at DESC
                LIMIT 4"
            )->fetchAll();

        $twoBanners = $this->db
            ->select("SELECT * FROM banners LIMIT 2")
            ->fetchAll();

        $bodyBanner = null;

        if (!empty($twoBanners[0]))
            $bodyBanner = $twoBanners[0];

        $sidebarBanner = null;

        if (!empty($twoBanners[1]))
            $sidebarBanner = $twoBanners[1];

        $popularPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                ORDER BY view DESC
                LIMIT 3"
            )->fetchAll();

        $mostCommentedPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                ORDER BY comments_count DESC
                LIMIT 4"
            )->fetchAll();

        $this->template(
            'app.index',
            compact(
                'settings',
                'menus',
                'topSelectedPosts',
                'breakingNews',
                'latestPosts',
                'bodyBanner',
                'sidebarBanner',
                'popularPosts',
                'mostCommentedPosts'
            )
        );
    }

    public function show($id)
    {
        $settings = $this->db
            ->select('SELECT * FROM settings')
            ->fetch();

        $menus = $this->db
            ->select('SELECT * FROM menus WHERE parent_id IS NULL')
            ->fetchAll();

        $sidebarBanner = $this->db
            ->select("SELECT * FROM banners LIMIT 1")
            ->fetch();

        $topSelectedPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                WHERE selected=2
                ORDER BY created_at DESC
                LIMIT 3"
            )->fetchAll();

        $popularPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                ORDER BY view DESC
                LIMIT 3"
            )->fetchAll();

        $mostCommentedPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                ORDER BY comments_count DESC
                LIMIT 4"
            )->fetchAll();

        $post = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                WHERE id=?",
                [$id]
            )->fetch();

        $previousPostId = $this->db
            ->select("SELECT id FROM posts WHERE id < ? ORDER BY id DESC LIMIT 1", [$id])
            ->fetchColumn();

        $nextPostId = $this->db
            ->select("SELECT id FROM posts WHERE id > ? ORDER BY id LIMIT 1", [$id])
            ->fetchColumn();

        $comments = $this->db
            ->select("SELECT 
                        comments.*,
                        (SELECT username FROM users WHERE users.id=comments.user_id) username
                    FROM comments
                    WHERE post_id=? AND status='approved'", [$id])
            ->fetchAll();

        $this->template(
            'app.show',
            compact(
                'settings',
                'menus',
                'topSelectedPosts',
                'sidebarBanner',
                'popularPosts',
                'mostCommentedPosts',
                'post',
                'previousPostId',
                'nextPostId',
                'comments'
            )
        );
    }

    public function category($id)
    {
        $category = $this->db
            ->select("SELECT * FROM categories WHERE id=?", [$id])
            ->fetch();

        if (!$category)
            $this->redirect('home');

        $settings = $this->db
            ->select('SELECT * FROM settings')
            ->fetch();

        $menus = $this->db
            ->select('SELECT * FROM menus WHERE parent_id IS NULL')
            ->fetchAll();

        $twoBanners = $this->db
            ->select("SELECT * FROM banners LIMIT 2")
            ->fetchAll();

        $bodyBanner = null;

        if (!empty($twoBanners[0]))
            $bodyBanner = $twoBanners[0];

        $sidebarBanner = null;

        if (!empty($twoBanners[1]))
            $sidebarBanner = $twoBanners[1];

        
        $topSelectedPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                WHERE selected=2
                ORDER BY created_at DESC
                LIMIT 3"
            )->fetchAll();

        $popularPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                ORDER BY view DESC
                LIMIT 3"
            )->fetchAll();

        $mostCommentedPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                ORDER BY comments_count DESC
                LIMIT 4"
            )->fetchAll();

        $breakingNews = $this->db
            ->select("SELECT * FROM posts WHERE breaking_news=2 ORDER BY created_at LIMIT 1")
            ->fetch();

        $categoryPosts = $this->db
            ->select(
                "SELECT 
                    posts.*,
                    (SELECT COUNT(*) FROM comments WHERE post_id=posts.id) comments_count,
                    (SELECT name FROM categories WHERE id=posts.cat_id) category_name,
                    (SELECT username FROM users WHERE id=posts.user_id) username
                FROM posts
                WHERE cat_id=?
                ORDER BY created_at DESC
                LIMIT 6",
                [$id]
            )->fetchAll();

        $this->template(
            'app.category',
            compact(
                'settings',
                'menus',
                'topSelectedPosts',
                'breakingNews',
                'bodyBanner',
                'sidebarBanner',
                'popularPosts',
                'mostCommentedPosts',
                'categoryPosts',
                'category'
            )
        );
    }

    public function commentStore($request, $postId)
    {
        if (!empty($_SESSION['user'])) {
            $this->db->insert(
                'comments',
                ['user_id', 'post_id', 'comment'],
                [$_SESSION['user'], $postId, $request['comment']]
            );
        }

        $this->redirectBack();
    }
}
