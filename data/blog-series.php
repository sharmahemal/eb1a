<?php
// Article series by Hemal Sharma. Text is in blog-series.json; {{img:..}} and {{post:..}} become real addresses.
return array_map(function (array $p): array {
    $p['content'] = preg_replace_callback('/\{\{(img|post):([^}]+)\}\}/',
        fn($m) => $m[1] === 'img' ? img($m[2]) : url('blog', $m[2]), $p['content']);
    return $p;
}, json_decode(file_get_contents(__DIR__ . '/blog-series.json'), true));
