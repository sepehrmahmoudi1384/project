<?php

namespace traits;

trait Template
{
    protected function template(string $template, $data = null)
    {
        $template = str_replace('.', '/', $template);
        $path = 'template/' . $template . '.php';

        if (!file_exists($path)) {
            echo 'File not found';
        }
        if ($data != null) {
            extract($data);
        }

        include $path;
    }

    protected function include(string $template, $data = null)
    {
        $template = str_replace('.', '/', $template);
        $path = 'template/' . $template . '.php';

        if (!file_exists($path)) {
            echo 'File not found';
        }
        if ($data != null) {
            extract($data);
        }

        include $path;
    }
}
