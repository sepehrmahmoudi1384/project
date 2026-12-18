<?php

namespace Admin;

class Banner extends Admin
{
    public function index()
    {
        $banners = $this->db
            ->select("SELECT * FROM banners ORDER BY id DESC")
            ->fetchAll();

        $this->template('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        $this->template('admin.banners.create');
    }

    public function store(array $request)
    {
        $request['image'] = $this->saveImage($request['image'], 'banner-image');

        if ($request['image']) {
            $this->db->insert('banners', array_keys($request), $request);
        }

        $this->redirect('admin/banner');
    }

    public function edit(int $id)
    {
        $banner = $this->db
            ->select("SELECT * FROM banners WHERE id=?", [$id])
            ->fetch();

        if (!$banner) {
            $this->redirect('admin/banner');
        }

        $this->template('admin.banners.edit', compact('banner'));
    }

    public function update(array $request, int $id)
    {
        if ($request['image']['tmp_name']) {
            $banner = $this->db
                ->select('SELECT * FROM banners WHERE id=?', [$id])
                ->fetch();
            $request['image'] = $this->saveImage($request['image'], 'banner-image');
            $this->removeImage($banner['image']);
        } else {
            unset($request['image']);
        }
        $this->db->update("banners", $id, array_keys($request), $request);
        $this->redirect('admin/banner');
    }

    public function delete(int $id)
    {
        $banner = $this->db
            ->select("SELECT * FROM banners WHERE id=?", [$id])
            ->fetch();

        if ($banner) {
            $this->removeImage($banner['image']);
            $this->db->delete('banners', $id);
        }

        $this->redirectBack();
    }
}
