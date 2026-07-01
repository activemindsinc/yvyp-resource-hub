<?php

namespace ActiveMinds\CPT;

use activeuse \src\Taxonomies\ResourceHubTax;
use \src\Taxonomies\TypeTax;
use \src\Taxonomies\TopicTax;

/**
 * @package ActiveMinds\CPT
 *
 */

final class ResourcePostType extends CPTBase
{
    public const POST_TYPE = "resource";

    public const TAXES = [
        TypeTax::TAX_SLUG,
        TopicTax::TAX_SLUG,
        ResourceHubTax::TAX_SLUG,
    ];

    protected const CPT = [
        'singular_name' => 'Resource', // Human friendly version
        'plural_name' => 'Resources',

        "args" => [
            "capability_type"       => "page",
            "supports" => [
                "title",
                "excerpt",
                "revisions",
//                "page-attributes",
                "thumbnail",
            ],
            "hierarchical"          => false,
            "public"                => true,
            "show_ui"               => true,
            "show_in_menu"          => true,
            "menu_position"         => 20,
            "show_in_admin_bar"     => true,
            "show_in_nav_menus"     => true,
            "can_export"            => true,
            "has_archive"           => false,
            "exclude_from_search"   => false,
            "publicly_queryable"    => true,
        ],

        "rewrite" => [
            // Usually plural hyphenated slug, singular here to reserve 'resources' for hubs
            // represented by top-level resource hub terms
            "slug"                  => "resource",
            "with_front"            => false,
            "pages"                 => true,
            "feeds"                 => true,
        ],

        "rest" => [
            'show' => true,
            "slug" => 'resources', // usually plural hyphenated slug
        ],

        'graphql' => [
            'show' => true,
            'singular' => 'resource', // usually camelCase slug
            'plural' => 'resources', // usually camelCase slug
        ],

        "taxonomies" => self::TAXES,
    ];
}
