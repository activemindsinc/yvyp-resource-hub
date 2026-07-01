<?php

namespace ActiveMinds\Taxonomies;

use ActiveMinds\CPT\EventPostType;
use \src\CPT\ResourcePostType;
use \src\CPT\VideoStoryPostType;

class TopicTax extends BaseTax
{
    public const TAX_SLUG = "topic";

    public const TAX_CFG = [
        'singular_name' => 'Topic', // Human Friendly
        'plural_name' => 'Topics', // Human friendly
        'object_types' => [
            "post",
            EventPostType::POST_TYPE,
            ResourcePostType::POST_TYPE,
            VideoStoryPostType::POST_TYPE,
        ],

        'hierarchical' => true, // true = category style, false = tag style

        'rewrite_slug' => 'topic', // singular slug using dash-case
        'rest_base' => 'topics', // plural slug using dash-case

        'graphql' => [
            'singular' => 'topic', // camelCase slug
            'plural' => 'topics', // camelCase slug
        ],
    ];
}