<?php

namespace active-minds-2024\src\Routers;

use \src\CPT\ResourcePostType;
use \src\Taxonomies\ResourceHubTax;

class ResourceTemplateRouter
{

    const YVYP_TERM_ID = 13;

    protected function __construct() {
        // prevent instantiation
    }

    public static function route(): void
    {
        add_filter('template_include', [static::class, 'routeResource'], 10, 1);
    }

    public static function routeResource( string $template ): string
    {
        $is_resource_post = is_singular(ResourcePostType::POST_TYPE);
        $is_resource_hub_tax = is_tax(ResourceHubTax::TAX_SLUG);

        // if we have nothing to do with Resource Hubs nor resources, continue gayly forward...
        if (! $is_resource_post  && ! $is_resource_hub_tax ) {
            return $template;
        }

        $object = get_queried_object();

        // handle single post template
        if ($is_resource_post) {
            return static::routeSingleResource($template, $object);
        }

        // handle taxonomy template
        return static::routeChildTaxTerm($template, $object);
    }

    /**
     * Checks if a given resource belongs to YVYP and, if so, routes it to the YVYP template
     * Routes to a basic resource template if not
     *
     * @param string $template the default template to use
     * @param mixed $object the post in question, usually a WP_Post
     * @return string the template to use
     */
    public static function routeSingleResource(string $template, mixed $object): string
    {
        $yvyp_template = get_template_directory() . '/single-resource--yvyp.php';

        // next, if this is a single resource, then get the terms

        // check if it is in the parent ResourceHub term of YVYP
        $yvyp_parent_term_query = wp_get_object_terms(
            object_ids: $object->ID,
            taxonomies: ResourceHubTax::TAX_SLUG,
            args: [
                'include' => [ static::YVYP_TERM_ID ],
//              'fields' => 'count' // this argument doesn't work with wp_get_object_terms and will crash the site!
            ],
        );
        $is_yvyp_parent_term = is_countable($yvyp_parent_term_query) && !empty($yvyp_parent_term_query);
        // top level YVYP resource hub selected, use the YVYP single resource template
        if ($is_yvyp_parent_term) {
            return $yvyp_template;
        }

        $yvyp_child_term_query = wp_get_object_terms(
            object_ids: $object->ID,
            taxonomies: ResourceHubTax::TAX_SLUG,
            args: [
                'parent' =>  static::YVYP_TERM_ID,
//                'fields' => 'count' // this argument doesn't work with wp_get_object_terms and will crash the site!
            ],
        );
        $is_yvyp_child_term = is_countable($yvyp_child_term_query) && !empty($yvyp_child_term_query);
        // descendant of YVYP resource hub selected, use the YVYP single resource template
        if ($is_yvyp_child_term) {
            return $yvyp_template;
        }

        // return base template
        return $template;
    }

    /**
     * Checks if a tax archive page belongs to YVYP. If so:
     *   - if is the YVYP index/parent page, use default WP template routing (taxonomy-resource-hub-13.php)
     *   - if is a YVYP child page, use the template "tmpl-yvyp-archive-child.php"
     * If not, use WP default template-based routing (taxonomy-resource-hub.php -> taxonomy.php -> archive.php -> index.php)
     *
     * @param string $template the default template to use
     * @param mixed $object the post in question, usually a WP_Post
     * @return string the template to use
     */
    public static function routeChildTaxTerm(string $template, mixed $object): string
    {
        $yvyp_archive_child_template = get_template_directory() . '/tmpl-yvyp-archive-child.php';

        $ancestors = get_ancestors( $object->term_id, ResourceHubTax::TAX_SLUG );
        if ( in_array( static::YVYP_TERM_ID, $ancestors ) ) {
            return $yvyp_archive_child_template;
        }

        return $template;
    }
}
