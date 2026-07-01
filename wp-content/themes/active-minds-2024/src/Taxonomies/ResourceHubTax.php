<?php

namespace ActiveMinds\Taxonomies;

use activeuse \src\CPT\ResourcePostType;
use \src\CPT\VideoStoryPostType;

class ResourceHubTax extends BaseTax
{
    public const TAX_SLUG = 'resource-hub';

    public const TAX_CFG = [
        'singular_name' => 'Resource Hub', // Human Friendly
        'plural_name' => 'Resource Hubs', // Human friendly
        'object_types' => [
            'post',
            ResourcePostType::POST_TYPE,
        ],

        'hierarchical' => true, // true = category style, false = tag style

        // usually singular slug using dash-case, differing here as hubs are the main
        // listing pages for resources
        'rewrite_slug' => 'resources',
        'rewrite_with_front' => false,
        'rewrite_hierarchical' => true, // whether urls of sub-categories should include parent categories
        'rest_base' => 'resource-hubs', // plural slug using dash-case

        'graphql' => [
            'singular' => 'resourceHub', // camelCase slug
            'plural' => 'resourceHubs', // camelCase slug
        ],
    ];
}
