<?php

// ensure this template is only used as a sub template
extract($args);
if (!isset($am_post) || !($am_post instanceof \src\Models\VideoStory)) {
    return;
}

get_component('header/single-video-story', '', [
    'breadcrumbs' => $breadcrumbs,
    'title' => $am_post->post_title,
    'subheading' => $am_post->meta('subheading'),
]);
