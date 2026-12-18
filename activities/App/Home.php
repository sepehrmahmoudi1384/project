<?php

namespace App;

use database\Database;
use traits\Redirect;
use traits\Template;

class Home
{
    use Redirect, Template;

    public function index()
    {
        $db = new Database;

        $settings = $db
            ->select('SELECT * FROM settings')
            ->fetch();

        $menus = $db
            ->select('SELECT * FROM menus WHERE parent_id IS NULL')
            ->fetchAll();

        $topSelectedPosts = $db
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

        $breakingNews = $db
            ->select("SELECT * FROM posts WHERE breaking_news=2 ORDER BY created_at LIMIT 1")
            ->fetch();

        $latestPosts = $db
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

        $twoBanners = $db
            ->select("SELECT * FROM banners LIMIT 2")
            ->fetchAll();

        $bodyBanner = null;
        
        if(!empty($twoBanners[0])) 
            $bodyBanner = $twoBanners[0];
        
        $sidebarBanner = null;
        
        if(!empty($twoBanners[1])) 
            $sidebarBanner = $twoBanners[1];

        $popularPosts = $db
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

        $mostCommentedPosts = $db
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
        $db = new Database;

        $settings = $db
            ->select('SELECT * FROM settings')
            ->fetch();

        $menus = $db
            ->select('SELECT * FROM menus WHERE parent_id IS NULL')
            ->fetchAll();

        $sidebarBanner = $db
            ->select("SELECT * FROM banners LIMIT 1")
            ->fetch();

        $topSelectedPosts = $db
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

        $popularPosts = $db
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

        $mostCommentedPosts = $db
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

        $post = $db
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

        $previousPostId = $db
            ->select("SELECT id FROM posts WHERE id < ? ORDER BY id DESC LIMIT 1", [$id])
            ->fetchColumn();

        $nextPostId = $db
            ->select("SELECT id FROM posts WHERE id > ? ORDER BY id LIMIT 1", [$id])
            ->fetchColumn();

        $comments = $db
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
        $db = new Database;
        $category = $db
            ->select("SELECT * FROM categories WHERE id=?", [$id])
            ->fetch();

        if (!$category)
            $this->redirect('home');

        $settings = $db
            ->select('SELECT * FROM settings')
            ->fetch();

        $menus = $db
            ->select('SELECT * FROM menus WHERE parent_id IS NULL')
            ->fetchAll();

        [$bodyBanner, $sidebarBanner] = $db
            ->select("SELECT * FROM banners LIMIT 2")
            ->fetchAll();

        $topSelectedPosts = $db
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

        $popularPosts = $db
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

        $mostCommentedPosts = $db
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

        $breakingNews = $db
            ->select("SELECT * FROM posts WHERE breaking_news=2 ORDER BY created_at LIMIT 1")
            ->fetch();

        $categoryPosts = $db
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
            $db = new Database;
            $db->insert(
                'comments',
                ['user_id', 'post_id', 'comment'],
                [$_SESSION['user'], $postId, $request['comment']]
            );
        }

        $this->redirectBack();
    }
}
