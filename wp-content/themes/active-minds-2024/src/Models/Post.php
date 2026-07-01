<?php

namespace ActiveMinds\Models;

use \src\Collectors\Collector;
use ActiveMinds\CPT\EventPostType;
use \src\CPT\ResourcePostType;
use \src\Taxonomies\TopicTax;
use \src\Taxonomies\TypeTax;
use WP_Error;
use WP_Post;
use WP_Term;


class Post extends \Timber\Post
{
    /**
     * Gets the Yoast SEO primary term
     * @param string $taxonomy defaults to TypeTax::TAX_SLUG
     * @return \WP_Term|null
     */
    public function primary_term(string $taxonomy = TypeTax::TAX_SLUG): WP_Term|null
    {
        $term_id = yoast_get_primary_term_id(
            taxonomy: $taxonomy,
            post: $this->id,
        );

        if ($term_id) {
            $term = get_term(
                term: $term_id,
                taxonomy: $taxonomy,
            );

            if ($term instanceof WP_Error) return null;
            if (is_array($term)) return null;
            return $term;
        }

        // if we're still here, no primary term -- it could be there is only 1 term
        $terms = get_the_terms(
            post: $this->id,
            taxonomy: $taxonomy,
        );
        if (is_array($terms)) {
            return $terms[0];
        }

        return null;
    }

    /**
     * Follows the format for Timber images and uses  
     * @return \Timber\Image
     */
    public function image(): \Timber\Image
    {
        $result = $this->thumbnail(); // Timber method @see https://timber.github.io/docs/v2/reference/timber-post/#thumbnail
        if (!empty($result)) {
            return $result;
        }

        $general_settings = get_field('general_settings', 'option');
        return \Timber::get_post($general_settings['default_image_square']['ID']);
    }

    public function featured_image(): \Timber\Image
    {
        return $this->image();
    }

    public function reading_time(): string|null
    {
        return YoastSEO()?->meta?->for_current_page()?->estimated_reading_time_minutes;
    }


    /**
     * @param int    $quantity the posts per page
     * @param string $taxonomy the tax slug to limit the search to, defaults to TopicTax
     * @param bool   $force_min_qty whether to include additional posts outside of the tax query if quantity is not met, default true
     * @return array WP_Post[]
     */
    public function related_posts_by_primary_term(
        int $quantity = 4,
//        array $post_types = [],
        string $taxonomy = TopicTax::TAX_SLUG,
        bool $force_min_qty = true,
    ): array
    {
        // build our base collector
        $collector = new Collector();
        $collector
            ->singleOrdering('rand')
            ->postsPerPage($quantity)
            ->withoutIDs([$this->id])
            ->withPostType([
                'post',
                'page',
                ResourcePostType::POST_TYPE,
            ]);

//        if (!empty ($post_types)) {
//            $collector->withPostType($post_types);
//        }

        // use the tax query if relevant
        $primary_term = $this->primary_term($taxonomy);
        if (!$primary_term) {
            // default to query without filters
            return array_map('\Timber\Timber::get_post', $collector->get()->posts);
        }

        // start the tax query
        $collector_with_tax_query = clone $collector;
        $collector_with_tax_query
            ->withSimpleTaxQuery(tax_name: $taxonomy, terms: $this->primary_term($taxonomy)->name);

        // check if we have enough items using only primary term
        $posts_by_tax_query = $collector_with_tax_query->get();
        if (!$force_min_qty || count($posts_by_tax_query->posts) >= $quantity) {
            // we do, send back the list
            return array_map('\Timber\Timber::get_post', $posts_by_tax_query->posts);
        }

        // we need more items, subtract the found ones already and re-run the query to find more without tax filter
        $collector->postsPerPage($quantity - count($posts_by_tax_query->posts));
        $collector->withoutIDs([
            $this->id,
            array_map(fn(WP_Post $post) => $post->ID, $posts_by_tax_query->posts),
        ]);
        return array_map('\Timber\Timber::get_post', $posts_by_tax_query->posts + $collector->get()->posts);
    }
}