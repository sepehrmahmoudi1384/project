<?php

namespace traits;

trait Template
{
    protected function template(string $template, $data = null)
    {
        $template = str_replace('.', '/', $template);
        $path = 'template/' . $template . '.php';

        if (file_exists($path)) {

            if ($data != null) {
                extract($data);
            }

            require_once $path;
        } else {
            echo 'File not found';
        }
    }
}
