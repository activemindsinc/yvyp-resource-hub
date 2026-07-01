<?php

// ensure this template is only used as a sub template
extract($args);
if (!isset($am_post) || !($am_post instanceof \src\Models\Resource)) {
    return;
}

if (!empty($related_resources)) {
    get_component('footer/related-resources', '-yvyp', [
        'heading' => $resources_settings['related_posts_heading'],
        'link' => [
            'url' => $resources_settings['related_posts_link_url'],
            'title' => $resources_settings['related_posts_link_text'],
        ],
        'related_resources' => $related_resources,
    ]);
}


if ($resources_settings['show_cta']) {
    get_component('footer/yvyp-footer', '', [
        'cta_image' => Timber::get_image($resources_settings['cta_image']),
        'cta_text' => $resources_settings['cta_text'],
        'cta_link' => $resources_settings['cta_link'],
    ]);
}