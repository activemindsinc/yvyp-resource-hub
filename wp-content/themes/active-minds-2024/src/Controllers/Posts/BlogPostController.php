<?php

namespace active-minds-2024\src\Controllers\Posts;

use \src\Collectors\Collector;
use \src\CPT\ResourcePostType;
use \src\Models\Post;
use \src\Models\Resource;
use \src\Taxonomies\ResourceHubTax;
use \src\Taxonomies\TopicTax;
use Timber\Timber;

class BlogPostController
{
    public Post $post;
    public static array $resource_settings;

    public function __construct(int $resource_id)
    {
        $this->post = Timber::get_post($resource_id);
        static::$resource_settings = get_field('resources_settings', 'options');
    }

    public function getActionHeading(): string|null
    {
        return static::$resource_settings['action_heading'];
    }
}
