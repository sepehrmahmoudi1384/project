<?php

namespace Auth;

class Auth 
{
    protected function redirect(string $url)
    {
        header("Location: " . (trim(BASE_URL, '/ ') . '/' . trim($url, '/ ')));
        exit;
    }

    protected function redirectBack()
    {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;        
    }

    private function hash(string $password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    private function sendMail(
        string $emailAddress, 
        string $object,
        string $body
    ) {
        
    }
}