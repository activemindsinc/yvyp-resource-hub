<?php

// ensure this template is only used as a sub template
extract($args);
if (!isset($am_post) || !($am_post instanceof \src\Models\Resource)) {
    return;
}


get_component('header/single-resource', '', [
    'mb_classes' => 'mb-[40px] lg:mb-[80px]',
    'bg_classes' => 'bg-green-light',
    'breadcrumbs' => $breadcrumbs,
    'btn_classes' => '',
    'color_classes' => '',
    'excerpt' => $am_post->excerpt(['read_more' => false]),
    'image' => $am_post->image(),
    'title' => $am_post->title(),
]);
