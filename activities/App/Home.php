<?php

namespace App;

class Home
{
    public function index()
    {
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