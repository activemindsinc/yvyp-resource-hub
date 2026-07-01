<?php

namespace ActiveMinds\Taxonomies;

abstract class BaseTax
{
    public const TAX_SLUG = "sample";

    public const TAX_CFG = [
        'singular_name' => 'Sample Taxonomy',
        'plural_name' => 'Sample Taxonomies',
        'object_types' => [],

        'public' => true, // whether to show taxonomy on front-end and in admin
        'publically_queryable' => true, // whether the taxonomy is publically queryable
        'hierarchical' => true,
        'show_ui' => true, // whether to show the admin ui,
        'show_in_rest' => true, // whether to show in rest API

        'rewrite_slug' => 'sample-taxonomy', // singular and - case
        'rewrite_with_front' => true, // whether urls should have post permalink prefix, e.g. `/blog/`
        'rewrite_hierarchical' => false, // whether urls of sub-categories should include parent categories
        'rest_base' => 'sample-taxonomy', // plural and - case like 'categories'

        'graphql' => [
            'singular' => 'sampleTaxonomy',
            'plural' => 'sampleTaxonomies',
        ],
    ];

    public static function register(): void
    {
        add_action('init', function () {
            register_taxonomy(
                taxonomy: static::TAX_SLUG,
                object_type: static::TAX_CFG['object_types'],
                args: [
                    'labels'            => [
                        'name'              => __(static::TAX_CFG['plural_name'], 'cc-app'),
                        'singular_name'     => __(static::TAX_CFG['singular_name'], 'cc-app'),
                        'search_items'      => __("Search " . static::TAX_CFG['plural_name'], 'cc-app'),
                        'all_items'         => __("All " . static::TAX_CFG['plural_name'], 'cc-app'),
                        'parent_item'       => __("Parent " . static::TAX_CFG['singular_name'], 'cc-app'),
                        'parent_item_colon' => __("Parent " . static::TAX_CFG['singular_name'] . ":", 'cc-app'),
                        'edit_item'         => __("Edit " . static::TAX_CFG['singular_name'], 'cc-app'),
                        'update_item'       => __("Update " . static::TAX_CFG['singular_name'], 'cc-app'),
                        'add_new_item'      => __("Add New " . static::TAX_CFG['singular_name'], 'cc-app'),
                        'new_item_name'     => __("New " . static::TAX_CFG['singular_name'] . " Name", 'cc-app'),
                        'menu_name'         => __(static::TAX_CFG['plural_name'], 'cc-app'),
                    ],
                    'description'       => null,
                    'public'            => static::TAX_CFG['public'] ?? true,
                    'publicly_queryable' => static::TAX_CFG['publically_queryable'] ?? true,
                    'hierarchical'      => static::TAX_CFG['hierarchical'],
                    'show_ui'           => static::TAX_CFG['show_ui'] ?? true,
                    'show_in_menu'      => true,
                    'show_in_nav_menus' => false,
                    'show_in_rest'      => static::TAX_CFG['show_in_rest'] ?? true,
                    'rest_base'         => static::TAX_CFG['rest_base'],
                    'show_admin_column' => true,
                    'query_var'         => static::TAX_SLUG,
                    'rewrite'           => [
                        "slug" => static::TAX_CFG['rewrite_slug'],
                        'with_front' => static::TAX_CFG['rewrite_with_front'] ?? true,
                        'hierarchical' => static::TAX_CFG['rewrite_hierarchical'] ?? false,
                    ],

                    'show_in_graphql'   => true,
                    'graphql_single_name' => static::TAX_CFG['graphql']['singular'],
                    'graphql_plural_name' => static::TAX_CFG['graphql']['plural'],
                ]
            );
        }, 0);
    }
}
