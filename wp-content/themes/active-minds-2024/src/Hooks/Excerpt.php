<?php

namespace ActiveMinds\Hooks;

use ActiveMinds\CPT\PersonaPostType;
use \src\CPT\VideoStoryPostType;
use ActiveMinds\Taxonomies\PersonaTypeTax;
use Yoast\WP\SEO\Presentations\Indexable_Presentation;

class Excerpt
{
    public static function init(): void
    {
        // Generate excerpts and meta descriptions from page
        // builder content, when custom excerpt not set.
        add_filter('get_the_excerpt', [static::class, 'getTheExcerpt'], 10, 2);
        add_filter('wpseo_metadesc', [static::class, 'getMetaDesc'], 10, 2);
    }

    public static function getTheExcerpt($excerpt, $post): string
    {

        if (!$excerpt && $post instanceof \WP_Post) {
            $excerpt = self::getPageBuilderContent($post);
        }

        return $excerpt;
    }

    public static function getMetaDesc(string $description, Indexable_Presentation $presentation): string
    {
        if (
            !$description &&
            $presentation->source instanceof \WP_Post &&
            $presentation->meta_description === '%%excerpt%%'
        ) {
            $content = self::getPageBuilderContent($presentation->source);
            $replacer = YoastSEO()->classes->get('WPSEO_Replace_Vars');

            // Replace post_content with page builder content.
            // Don't use post_excerpt, as it won't be trimmed and formatted be WPSEO plugin.
            $replace_args =  [...(array) $presentation->source, 'post_content' => $content];

            // Manually run the Yoast placeholder replacement, changing %%excerpt%%
            // into text generated from the page builder content.
            $description = $replacer->replace($presentation->meta_description, $replace_args);
        }

        return $description;
    }

    protected static function getPageBuilderContent(\WP_Post $post): string
    {
        $content_key = self::getContentMetaKey($post);
        $content = $content_key ? get_field($content_key, $post->ID) : '';

        return self::removeExtraneousContent($content);
    }

    protected static function getContentMetaKey(\WP_Post $post): string
    {
        global $wpdb;

        $content_key = '';

        // Find the relevant ACF content field, depending upon post_type.
        if ($post->post_type === VideoStoryPostType::POST_TYPE) {
            $content_key = 'subheading';
        } elseif ($post->post_type === PersonaPostType::POST_TYPE && has_term('staff', PersonaTypeTax::TAX_SLUG, $post)) {
            $content_key = 'employee_fields_bio';
        } else {
             // Layouts are numbered sequentially, e.g. `layout_0_...`, `layout_1_...`,
             // get the first one with non-empty content for the post
            $content_key = $wpdb->get_var($wpdb->prepare(
                "SELECT meta_key
                     FROM {$wpdb->postmeta}
                     WHERE post_id = %d
                     AND meta_key LIKE %s
                     AND TRIM(meta_value) != ''
                     AND meta_value IS NOT NULL
                     ORDER BY meta_key ASC
                     LIMIT 1",
                $post->ID,
                // Pattern for ACF flexible content text/wysiwyg fields,
                // e.g. `layout_0_content` or `layout_2_content_wysiwyg`
                'layouts_%_content%'
            ));
        }

        return $content_key ?? '';
    }

    protected static function removeExtraneousContent(string $content): string
    {
        if ($content) {
            // Remove embed urls on their own line.
            // (regex borrowed from WP_Embed::autoembed)
            $content = preg_replace('|^(\s*)(https?://[^\s<>"]+)(\s*)$|im', '', $content);

            // Remove highlight placeholders for displaying in excerpt.
            $content = str_replace(['{{h}}', '{{/h}}'], '', $content);

            // Remove `p` tags and structural HTML, but keep formatting and links.
            $content = wp_kses($content, 'data');
        }

        return $content;
    }
}
