<?php

namespace Admin;

use Auth\Auth;
use traits\ImageUpload;
use traits\Redirect;
use traits\Template;

class Admin
{
    use Redirect, Template, ImageUpload;

    public function __construct()
    {
        $auth = new Auth;
        $auth->checkAdmin();
    }
}
