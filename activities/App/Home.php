<?php

namespace App;

use database\Database;

class Home
{
    public function index()
    {
        $db = new Database;

        $settings = $db
            ->select('SELECT * FROM settings')
            ->fetch();

        $menus = $db
            ->select('SELECT * FROM menus WHERE parent_id IS NULL')
            ->fetchAll();
        require_once BASE_PATH . '/template/app/index.php';
    }

    public function show($id)
    {
        dd('hi');
    }
    public function category($cat_id)
    {
        dd('hi!!');
    }
    public function commentStore($request)
    {
        dd('hi');
    }
    protected function redirectBack()
    {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}