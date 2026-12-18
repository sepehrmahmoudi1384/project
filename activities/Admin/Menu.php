<?php

namespace Admin;

class Menu extends Admin
{
    public function index()
    {
        $menus = $this->db
            ->select("SELECT menus.*, parentMenus.name parent_name
                FROM menus
                LEFT JOIN menus parentMenus ON menus.parent_id = parentMenus.id
                ORDER BY id DESC")
            ->fetchAll();

        $this->template('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        $parentMenus = $this->db
            ->select("SELECT * FROM menus WHERE parent_id IS NULL")
            ->fetchAll();

        $this->template('admin.menus.create', compact('parentMenus'));
    }

    public function store(array $request)
    {
        $request = array_filter($request);
        $this->db->insert('menus', array_keys($request), $request);
        $this->redirect('admin/menu');
    }

    public function edit(int $id)
    {

        $menu = $this->db
            ->select('SELECT * FROM menus WHERE id=?', [$id])
            ->fetch();

        if (!$menu) {
            $this->redirectBack();
        }

        $parentMenus = $this->db
            ->select("SELECT * 
                FROM menus 
                WHERE parent_id IS NULL")
            ->fetchAll();

        $parentMenus = array_filter($parentMenus, fn($m) => $m['id'] != $id);

        $this->template('admin.menus.edit', compact('parentMenus', 'menu'));
    }

    public function update(array $request, int $id)
    {
        $this->db->update("menus", $id, array_keys($request), $request);
        $this->redirect('admin/menu');
    }

    public function delete(int $id)
    {
        $this->db->delete('menus', $id);
        $this->redirect('admin/menu');
    }
}
