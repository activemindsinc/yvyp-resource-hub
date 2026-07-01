<?php

// ensure this template is only used as a sub template
extract($args);
if (!isset($am_post) || !($am_post instanceof \src\Models\VideoStory)) {
    return;
}

get_template_part(
    slug: 'single-post',
    name: '-tags',
    args: [
        'am_post' => $am_post,
        'heading' => 'Explore topics in this story'
    ]
);

if (!empty($more_stories)) {
    get_component('footer/more-stories', '', [
        'heading' => $resources_settings['more_stories_text'],
        'stories' => $more_stories,
        'link' => $resources_settings['more_stories_link'],
    ]);
}

if ($resources_settings['show_cta']) {
    get_component('footer/yvyp-footer', '', [
        'cta_image' => Timber::get_image($resources_settings['cta_image']),
        'cta_text' => $resources_settings['cta_text'],
        'cta_link' => $resources_settings['cta_link'],
    ]);
}