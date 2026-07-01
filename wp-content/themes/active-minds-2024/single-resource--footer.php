<?php

// ensure this template is only used as a sub template
extract($args);
if (!isset($am_post) || !($am_post instanceof \src\Models\Resource)) {
    return;
}

if (!empty($related_resources)) {
    echo "<div class='container'>";
    get_component('footer/related-posts', '', [
        'heading' => $resources_settings['related_posts_heading'],
        'link' => [
            'url' => $resources_settings['related_posts_link_url'],
            'title' => $resources_settings['related_posts_link_text'],
        ],
        'related_posts' => $related_resources['posts'],
    ]);
    echo "</div>";
}
