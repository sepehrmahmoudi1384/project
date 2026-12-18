<?php

namespace Admin;

class Settings extends Admin
{
    public function index()
    {

        $settings = $this->db
            ->select("SELECT * FROM settings LIMIT 1")
            ->fetch();

        if (!$settings) {
            $this->redirect('admin/settings/edit');
        }

        $this->template('admin.settings.index', compact('settings'));
    }

    public function edit()
    {

        $edit_mode = true;

        $settings = $this->db
            ->select("SELECT * FROM settings LIMIT 1")
            ->fetch();

        if (!$settings) {
            $edit_mode = false;
        }

        $this->template('admin.settings.edit', compact('settings', 'edit_mode'));
    }

    public function update(array $request)
    {

        if (!empty($request['logo']['tmp_name'])) {
            $request['logo'] = $this->saveImage(
                $request['logo'],
                'settings',
                'logo'
            );
        } else {
            unset($request['logo']);
        }

        if (!empty($request['icon']['tmp_name'])) {
            $request['icon'] = $this->saveImage(
                $request['icon'],
                'settings',
                'icon'
            );
        } else {
            unset($request['icon']);
        }

        $settings = $this->db
            ->select("SELECT * FROM settings LIMIT 1")
            ->fetch();

        if ($settings) {
            $this->db->update("settings", $settings['id'], array_keys($request), $request);
        } else {
            $this->db->insert('settings', array_keys($request), $request);
        }

        $this->redirect('admin/settings');
    }
}
