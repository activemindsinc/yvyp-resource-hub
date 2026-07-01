<?php

namespace ActiveMinds\Taxonomies;

use activeuse \src\CPT\ResourcePostType;

class TypeTax extends BaseTax
{
    public const TAX_SLUG = "type";

    public const TAX_CFG = [
        'singular_name' => 'Type', // Human Friendly
        'plural_name' => 'Types', // Human friendly
        'object_types' => [
            "post",
            ResourcePostType::POST_TYPE,
        ],

        'hierarchical' => true, // true = category style, false = tag style

        'rewrite_slug' => 'type', // singular slug using dash-case
        'rewrite_with_front' => false, // whether urls should have post permalink prefix, e.g. `/blog/`
        'rest_base' => 'types', // plural slug using dash-case

        'graphql' => [
            'singular' => 'type', // camelCase slug
            'plural' => 'types', // camelCase slug
        ],
    ];
}
