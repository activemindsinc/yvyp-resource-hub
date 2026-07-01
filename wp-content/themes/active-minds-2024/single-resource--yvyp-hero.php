<?php

// ensure this template is only used as a sub template
extract($args);
if (!isset($am_post) || !($am_post instanceof \src\Models\Resource)) {
    return;
}

$rand_header_bg = $am_post->getRandomHeaderBackground();

get_component('header/single-resource', '', [
    'mb_classes' => 'mb-0',
//    'bg_classes' => 'bg-blue-light',
    'bg_image' => $rand_header_bg,
    'breadcrumbs' => $breadcrumbs,
    'btn_classes' => '',
    'color_classes' => '',
    'excerpt' => $am_post->excerpt(['read_more' => false]),
    'image' => $am_post->image(),
    'title' => $am_post->title(),
]);
