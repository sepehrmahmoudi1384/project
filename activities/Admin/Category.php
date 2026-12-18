<?php

namespace Admin;

class Category extends Admin
{
    public function index()
    {
        $categories = $this->db->select("SELECT * FROM categories ORDER BY id DESC");
        $this->template('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->template('admin.categories.create');
    }

    public function store(array $request)
    {
        $this->db->insert('categories', array_keys($request), $request);
        $this->redirect('admin/category');
    }

    public function edit(int $id)
    {
        $category = $this->db
            ->select("SELECT * FROM categories WHERE id=?", [$id])
            ->fetch();

        if (!$category) {
            $this->redirect('admin/category');
        }

        $this->template('admin.categories.edit', compact('category'));        
    }

    public function update(array $request, int $id)
    {
        $this->db->update("categories", $id, array_keys($request), $request);
        $this->redirect('admin/category');
    }

    public function delete(int $id) {
        $this->db->delete('categories', $id);
        $this->redirect('admin/category');
    }
}
