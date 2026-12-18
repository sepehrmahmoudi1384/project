<?php

namespace Admin;

class Post extends Admin
{
    public function index()
    {
        $posts = $this->db
            ->select(
                "SELECT p.*, u.username, c.name category_name
                FROM posts p 
                JOIN users u ON p.user_id = u.id 
                JOIN categories c ON p.cat_id = c.id
                ORDER BY id DESC"
            )
            ->fetchAll();

        $this->template('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = $this->db
            ->select("SELECT * FROM categories")
            ->fetchAll();

        $this->template('admin.posts.create', compact('categories'));
    }

    public function store(array $request)
    {
        $realTimestamp = intval(substr($request['published_at'], 0, -3));
        $request['published_at'] = date('Y-m-d H:i:s', $realTimestamp);
        if ($request['cat_id']) {
            $request['image'] = $this->saveImage($request['image'], 'post-image');

            if ($request['image']) {
                $request['user_id'] = $_SESSION['user'];
                $this->db->insert('posts', array_keys($request), $request);
                $this->redirect('admin/post');
            } else {
                $this->redirect('admin/post');
            }
        } else {
            $this->redirect('admin/post');
        }
    }

    public function delete(int $id)
    {
        $post = $this->db
            ->select('SELECT * FROM posts WHERE id=?', [$id])
            ->fetch();

        if ($post) {
            $this->removeImage($post['image']);
            $this->db->delete('posts', $id);
        }
        $this->redirectBack();
    }

    public function selected(int $id)
    {
        $post = $this->db
            ->select('SELECT * FROM posts WHERE id=?', [$id])
            ->fetch();

        if (empty($post)) {
            $this->redirectBack();
        }

        if ($post['selected'] == 2) {
            $this->db->update('posts', $id, ['selected'], [1]);
        } else {
            $this->db->update('posts', $id, ['selected'], [2]);
        }

        $this->redirectBack();
    }

    public function breakingNews(int $id)
    {
        $post = $this->db
            ->select('SELECT * FROM posts WHERE id=?', [$id])
            ->fetch();

        if (empty($post)) {
            $this->redirectBack();
        }

        if ($post['breaking_news'] == 2) {
            $this->db->update('posts', $id, ['breaking_news'], [1]);
        } else {
            $this->db->update('posts', $id, ['breaking_news'], [2]);
        }

        $this->redirectBack();
    }

    public function edit($id)
    {
        $post = $this->db
            ->select("SELECT * FROM posts WHERE id = ?", [$id])
            ->fetch();
        $categories = $this->db
            ->select("SELECT * FROM categories")
            ->fetchAll();

        if (!$post) {
            $this->redirect('admin/post');
        }

        $this->template('admin.posts.edit', compact('categories', 'post'));
    }

    public function update($request, $id)
    {
        $realTimestamp = intval(substr($request['published_at'], 0, -3));
        $request['published_at'] = date('Y-m-d H:i:s', $realTimestamp);
        if ($request['cat_id']) {

            if ($request['image']['tmp_name'] != null) {
                $post = $this->db->select("SELECT * FROM posts WHERE id=?", [$id])->fetch();
                $this->removeImage($post['image']);
                $request['image'] = $this->saveImage($request['image'], 'post-image');
            } else {
                unset($request['image']);
            }

            $request = array_merge($request, ['user_id' => 1]);
            $this->db->update('posts', $id, array_keys($request), $request);
            $this->redirect('admin/post');
        } else {
            $this->redirect('admin/post');
        }
    }
}
