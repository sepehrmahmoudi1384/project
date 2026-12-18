<?php

namespace Admin;

use database\Database;

class Category extends Admin
{
    public function index()
    {
        $db = new Database;
        $categories = $db->select("SELECT * FROM categories ORDER BY id DESC");
        $this->template('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->template('admin.categories.create');
    }

    public function store(array $request)
    {
        $db = new Database;
        $db->insert('categories', array_keys($request), $request);
        $this->redirect('admin/category');
    }

    public function edit(int $id)
    {
        $db = new Database;
        $category = $db
            ->select("SELECT * FROM categories WHERE id=?", [$id])
            ->fetch();

        if (!$category) {
            $this->redirect('admin/category');
        }

        $this->template('admin.categories.edit', compact('category'));        
    }

    public function update(array $request, int $id)
    {
        $db = new Database;
        $db->update("categories", $id, array_keys($request), $request);
        $this->redirect('admin/category');
    }

    public function delete(int $id) {
        $db = new Database;
        $db->delete('categories', $id);
        $this->redirect('admin/category');
    }
}
