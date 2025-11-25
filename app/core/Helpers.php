<?php
// app/core/Helpers.php

if (!function_exists('redirect')) {
    function redirect($url)
    {
        if (preg_match('#^https?://#i', $url)) {
            header('Location: ' . $url);
        } else {
            $base = rtrim(BASE_URL, '/');
            $path = ltrim($url, '/');
            header('Location: ' . $base . '/' . $path);
        }
        exit;
    }
}

if (!function_exists('view')) {
    function view($path, $data = []) {
        extract($data);
        require "../app/views/{$path}.php";
    }
}

if (!function_exists('class_basename')) {
    function class_basename($class)
    {
        $class = is_object($class) ? get_class($class) : $class;
        return basename(str_replace('\\', '/', $class));
    }
}