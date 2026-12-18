<?php

namespace Admin;

use Auth\Auth;
use traits\ImageUpload;
use traits\Redirect;
use traits\Template;
use database\Database;

class Admin
{
    use Redirect, Template, ImageUpload;

    public function __construct(protected Database $db, protected Auth $auth)
    {
        $auth->checkAdmin();
    }
}
