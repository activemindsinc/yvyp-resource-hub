<?php

namespace ActiveMinds\CPT;

abstract class CPTBase {

    public const POST_TYPE = "sample-cpt";
    
    public const TAXES = [
//        "category",
    ];

    public static function register(): void
    {
        add_action( 'init', [
            static::class,
            'registerCustomPostType',
        ], 0 );
        add_action( 'init', [
            static::class,
            'registerTaxes',
        ], 0 );
    }

    /**
     * Registers the custom post type
     * @see https://developer.wordpress.org/reference/functions/register_post_type/
     * @return void
     */
	public static function registerCustomPostType(): void
    {
        $args = [
                "label"                 => __( static::CPT['plural_name'], "am2024" ),
                "description"           => __( static::CPT['plural_name'] . " for Active Minds", "am2024" ),
                "labels"                => static::getLabels(),
                "rewrite"               => static::CPT['rewrite'],
                "show_in_rest"          => static::CPT['rest']['show'],
                "rest_base"             => static::CPT['rest']['slug'],
                'show_in_graphql'       => static::CPT['graphql']['show'],
                'graphql_single_name'   => static::CPT['graphql']['singular'],
                'graphql_plural_name'   => static::CPT['graphql']['plural'],
            ] + static::CPT['args'];
        register_post_type( static::POST_TYPE, $args );
    }

    protected static function getLabels(): array
    {
        return [
            "name"                  => _x( static::CPT['plural_name'], "Post Type General Name", "am2024" ),
            "singular_name"         => _x( static::CPT['singular_name'], "Post Type Singular Name", "am2024" ),
            "menu_name"             => __( static::CPT['plural_name'], "am2024" ),
            "name_admin_bar"        => __( static::CPT['plural_name'], "am2024" ),
            "archives"              => __( static::CPT['plural_name'] . " List (Archive)", "am2024" ),
            "attributes"            => __( static::CPT['singular_name'] . " Attributes", "am2024" ),
            "parent_item_colon"     => __( "Parent " . static::CPT['singular_name'] . ":", "am2024" ),
            "all_items"             => __( "All " . static::CPT['plural_name'], "am2024" ),
            "add_new_item"          => __( "Add New " . static::CPT['singular_name'], "am2024" ),
            "add_new"               => __( "Add New", "am2024" ),
            "new_item"              => __( "New " . static::CPT['singular_name'], "am2024" ),
            "edit_item"             => __( "Edit " . static::CPT['singular_name'], "am2024" ),
            "update_item"           => __( "Update " . static::CPT['singular_name'], "am2024" ),
            "view_item"             => __( "View " . static::CPT['plural_name'], "am2024" ),
            "view_items"            => __( "View " . static::CPT['plural_name'], "am2024" ),
            "search_items"          => __( "Search " .static::CPT['plural_name'], "am2024" ),
            "not_found"             => __( "Not found", "am2024" ),
            "not_found_in_trash"    => __( "Not found in Trash", "am2024" ),
            "featured_image"        => __( "Featured Image", "am2024" ),
            "set_featured_image"    => __( "Set featured image", "am2024" ),
            "remove_featured_image" => __( "Remove featured image", "am2024" ),
            "use_featured_image"    => __( "Use as featured image", "am2024" ),
            "insert_into_item"      => __( "Insert into " . static::CPT['singular_name'] , "am2024" ),
            "uploaded_to_this_item" => __( "Uploaded to this " . static::CPT['singular_name'], "am2024" ),
            "items_list"            => __( static::CPT['plural_name'] . " list", "am2024" ),
            "items_list_navigation" => __( static::CPT['plural_name'] . " list navigation", "am2024" ),
            "filter_items_list"     => __( "Filter items list", "am2024" ),
        ];
    }

    /**
     * Registers the taxonomies for this CPT
     * @see https://developer.wordpress.org/reference/functions/register_taxonomy/
     * @return void
     */
    public static function registerTaxes(): void
    {
        foreach(static::TAXES as $tax_slug) {
            register_taxonomy_for_object_type($tax_slug, static::POST_TYPE);
        }
    }
}