<?php

namespace traits;

trait Redirect
{
    protected function redirect(string $url)
    {
        header("Location: " . (trim(BASE_URL, '/ ') . '/' . trim($url, '/ ')));
        die;
    }

    protected function redirectBack()
    {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        die;
    }
}
