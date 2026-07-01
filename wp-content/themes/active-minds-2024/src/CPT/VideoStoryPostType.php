<?php

namespace ActiveMinds\CPT;

use activeuse \src\Taxonomies\ResourceHubTax;
use \src\Taxonomies\TopicTax;
use \src\Taxonomies\TypeTax;

/**
 * @package ActiveMinds\CPT
 *
 */

final class VideoStoryPostType extends CPTBase {

    public const POST_TYPE = "video-story";

    public const TAXES = [
        TopicTax::TAX_SLUG,
    ];


    protected const CPT = [
        'singular_name' => 'Video Story', // Human friendly version
        'plural_name' => 'Video Stories',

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
            "has_archive"           => true,
            "exclude_from_search"   => false,
            "publicly_queryable"    => true,
        ],

        "rewrite" => [
            "slug"                  => "video-stories", // usually plural hyphenated slug
            "with_front"            => false,
            "pages"                 => true,
            "feeds"                 => true,
        ],

        "rest" => [
            'show' => true,
            "slug" => 'video-stories', // usually plural hyphenated slug
        ],

        'graphql' => [
            'show' => true,
            'singular' => 'videoStory', // usually camelCase slug
            'plural' => 'videoStories', // usually camelCase slug
        ],

        "taxonomies" => self::TAXES,
    ];
}