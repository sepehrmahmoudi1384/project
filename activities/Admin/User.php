<?php

namespace Admin;

class User extends Admin
{
    public function index()
    {
        $users = $this->db->select("SELECT * FROM users ORDER BY id DESC");
        $this->template('admin.users.index', compact('users'));
    }

    public function edit(int $id)
    {
        $user = $this->db
            ->select("SELECT * FROM users WHERE id=?", [$id])
            ->fetch();

        if (!$user) {
            $this->redirect('admin/category');
        }

        $this->template('admin.users.edit', compact('user'));
    }

    public function update(array $request, int $id)
    {
        $allowedFields = ['username', 'permission'];
        $request = array_filter(
            $request,
            fn($key) => in_array($key, $allowedFields),
            ARRAY_FILTER_USE_KEY
        );
        $this->db->update("users", $id, array_keys($request), $request);
        $this->redirect('admin/user');
    }

    public function permission(int $id)
    {
        $post = $this->db
            ->select("SELECT * FROM users WHERE id=?", [$id])
            ->fetch();

        if (!$post) {
            $this->redirectBack();
        }

        if ($post['permission'] === 'user') {
            $this->db->update('users', $id, ['permission'], ['admin']);
        } elseif ($post['permission'] === 'admin') {
            $this->db->update('users', $id, ['permission'], ['user']);
        }

        $this->redirectBack();
    }

    public function delete($id)
    {
        $this->db->delete('users', $id);
        $this->redirect('admin/category');
    }
}
