<?php

namespace active-minds-2024\src\Collectors;

use WP_Query;

/**
 * Class Collector
 *
 * Serves as a wrapper class to WP_Query to handle things such as
 * pagination, filter, sorting, etc, of resources
 *
 */

class Collector
{
    protected ?WP_Query $query = null;

    protected int $page_number;
    protected array|string|null $post_type = 'any';
    protected ?string $post_status = 'publish';
    protected int $posts_per_page;
    protected null|array|string $order_by = [];
    protected ?array $include_post_ids = [];
    protected ?array $exclude_post_ids = [];
    protected ?string $search_term = null;
//    protected ?string $category_slug = null; // TODO replace with tax query if we need more advanced functionality
    protected ?array $simple_tax_query = [];
    protected ?array $meta_query = [];
    protected bool $exclude_stickies = true;

    protected ?array $args = [];

    /**
     * The constructor
     */
    public function __construct()
    {
        $this->page_number = 1;
        $this->posts_per_page = 12;
        $this->meta_query = [
            "relation" => "AND" // default, not needed, but here to be clear
        ];
    }

    /**
     * Sets the default order by, children classes should override if sorting is different
     *
     * @return Collector for chaining purposes
     */
    protected function defaultOrderBy(): self
    {
        $this->order('post_title');

        return $this;
    }

    /**
     * Sets the arguments passed to default query
     * Child classes may override this if needed
     * @return array the arguments passed to WP_Query
     */
    protected function getQueryArgs(): array
    {
        $args = [
            'exclude_sticky_posts' => $this->exclude_stickies,
            'post_type' => $this->post_type,
            'post_status' => $this->post_status,
            'posts_per_page' => $this->posts_per_page,
            'paged' => $this->page_number,
            'meta_query' => $this->meta_query,
            'orderby' => $this->order_by,
        ];

        // include, or exclude (if not include set), specific IDs
        if (!empty($this->include_post_ids)) {
            $args['post__in'] = $this->include_post_ids;
        } elseif (!empty($this->exclude_post_ids)) {
            $args['post__not_in'] = $this->exclude_post_ids;
        }

        if (!is_null($this->search_term)) {
            $args['s'] = $this->search_term;
            // using this causes extended search to override our parameters, such as post_type, post_status, etc
//            $_REQUEST['wpessid'] = true; // support for WP Extended Search when using REST
        }

        if (!empty($this->simple_tax_query)) {
            $args['tax_query'] = $this->simple_tax_query;
        }

        foreach ($this->args as $key => $value) {
            $args[$key] = $value;
        }

        return $args;
    }

    /**
     * Runs the WP_Query
     */
    protected function executeQuery(): void
    {
        if (empty($this->order_by)) {
            $this->defaultOrderBy();
        }

        $args = $this->getQueryArgs();
        // DEBUG HELPER
//        echo "<pre>"; var_dump($args); echo "</pre>";
        $this->query = new WP_Query($args);
    }

    /**
     * Adds a filter of a specific post type. use 'any' for all post types
     * @param array|string|null $post_type 'any', a post type, or an array of post types
     * @return Collector for chaining purposes
     */
    public function withPostType(null|array|string $post_type = 'any'): self
    {
        if (empty($post_type)) {
            $post_type = 'any';
        }
        $this->post_type = $post_type;
        return $this;
    }

    /**
     * Adds a filter of a specific post type. use 'any' for all post statuses
     * @param ?string $post_status the comma-separated list of post statuses, or 'any' for all post statuses
     * @return Collector for chaining purposes
     */
    public function withPostStatus(?string $post_status): self
    {
        $this->post_status = $post_status;
        return $this;
    }


    /**
     * @return WP_Query the WP_Query object
     */
    public function get(): WP_Query
    {
        if (! $this->query) {
            $this->executeQuery();
        }

        return $this->query ?? new WP_Query(); // Return empty query if null for safety
    }


    /**
     * @param ?array $inner_query the inner array of a meta query
     * @return Collector for chaining purposes
     */
    public function withMetaQuery(?array $inner_query): self
    {
        $this->meta_query[] = $inner_query;

        return $this;
    }

    public function setMetaQueryRelation(string $relation): self
    {
        $this->meta_query['relation'] = $relation;
        return $this;
    }

//    /**
//     * Adds 'category_name' to the WP_Query to limit posts retrieved to a given category
//     * @param string|null $slug the category slug
//     * @return Collector for chaining purposes
//     */
//  public function withCategorySlug(string $slug) {
//      $this->category_slug = $slug;
//      return $this;
//    }

    public function withSimpleTaxQuery(
        string $tax_name,
        string|array $terms,
        string $field = 'slug',
        string $operator = 'IN'
    ): self {
        if (!isset($this->simple_tax_query['relation']) || !$this->simple_tax_query['relation']) {
            $this->simple_tax_query['relation'] = 'OR'; // default to OR for a simple tax query (OR by the tax group)
        }

        $this->simple_tax_query[$tax_name] = $this->simple_tax_query[$tax_name] ?? [
            'taxonomy' => $tax_name,
            'field' => $field,
            'terms' => [],
            'operator' => $operator, // 'IN' is like OR for the terms themselves
        ];

        if (is_array($terms)) {
            // overwrite the existing array with the new array
            $this->simple_tax_query[$tax_name]['terms'] = $terms;
        } else {
            // append the new array value
            $this->simple_tax_query[$tax_name]['terms'][] = $terms;
        }

        return $this;
    }

    public function setSimpleTaxQueryRelation(string $relation): self
    {
        $this->simple_tax_query['relation'] = $relation;
        return $this;
    }

    /**
     * Filters only post IDs within a given array, for a single ID just pass an array with a single value
     * @param array $ids a list of integer post IDs
     * @return Collector for chaining purposes
     */
    public function withIDs(array $ids): self
    {
        $this->include_post_ids = array_map('intval', $ids);

        return $this;
    }

    /**
     * Filters only post IDs within a given array, for a single ID just pass an array with a single value
     * @param array $ids a list of integer post IDs
     * @return Collector for chaining purposes
     */
    public function withoutIDs(array $ids): self
    {
        $this->exclude_post_ids = array_map('intval', $ids);

        return $this;
    }

    /**
     * Sets ignore_sticky_posts = false in WP_Query
     * @param int|bool $val 1 or 0
     * @return Collector for chaining purposes
     */
    public function includeStickies(int|bool $val): self
    {
        $this->exclude_stickies = (bool) $val;

        return $this;
    }


    /**
     * Assigns the order of the query
     * This can be called multiple times; however, the way
     * WP handles this it is unclear which call will serve as primary,
     * then secondary, tertiary, etc.
     * @param string $field the field to order by
     * @param string $direction ASC or DESC, default ASC
     * @return Collector for chaining purposes
     */
    public function order(string $field, string $direction = "ASC"): self
    {
        if ($field === "rand") {
            $this->order_by = $field;
            return $this;
        }

        if (!is_array($this->order_by)) {
            $this->order_by = [];
        }

        $this->order_by[$field] = $direction;

        return $this;
    }

    /**
     * Overwrites any default ordering to set the order to a new array
     * @param string $field the field to order by
     * @param string $direction ASC or DESC, default ASC
     * @return Collector for chaining purposes
     */
    public function singleOrdering(string $field, string $direction = "ASC"): self
    {
        $this->order_by = [$field => $direction];

        return $this;
    }

    public function orderByMeta(string $meta_key, string $direction = 'ASC'): self
    {
        $this->order_by = ['meta_value' => $direction];
        $this->args['meta_key'] = $meta_key;

        return $this;
    }

    /**
     * Alias for paged()
     * @param int $page the page number to retrieve
     * @return Collector for chaining purposes
     */
    public function page(int $page): self
    {
        $this->paged($page);

        return $this;
    }

    /**
     * Sets the page number
     * @param int|string $page the page number to retrieve
     * @return Collector for chaining purposes
     */
    public function paged(int|string $page): self
    {
        $this->page_number = (int) $page;

        return $this;
    }

    /**
     * Sets the posts per page for this query
     * @param int|string $ppp the posts per page
     * @return Collector for chaining purposes
     */
    public function postsPerPage(int|string $ppp): self
    {
        $this->posts_per_page = (int) $ppp;

        return $this;
    }

    /**
     * Sets the search term
     * @param ?string $s the search term
     * @return Collector for chaining purposes
     */
    public function search(?string $s): self
    {
        $this->search_term = $s;

        return $this;
    }

    /**
     * This should only be run after the query has been executed. It will attach _all_ post meta
     * for each post in the result to the post object
     * @todo consider if this is the n+1 query problem or if WP caching solves it. If n+1, figure out a better solution
     * @return Collector for chaining purposes
     */
    public function bindAllMetaToPosts(): self
    {
        // ensure we've run the query
        if (! $this->query) {
            return $this;
        }

        // ensure we have data
        if (! $this->query->posts) {
            return $this;
        }

        foreach ($this->query->posts as $key => $p) {
            $this->query->posts[$key]->meta = get_post_meta($p->ID);
        }

        return $this;
    }

    /**
     * This should only be run after the query has been executed. It will attach a single post meta value
     * for each post in the result to the post object.
     * @todo consider if this is the n+1 query problem or if WP caching solves it. If n+1, figure out a better solution
     * @param ?string $meta_key the meta key to bind to the post.
     * @return Collector for chaining purposes
     */
    public function bindSingleMetaToPosts(?string $meta_key): self
    {
        // ensure we've run the query
        if (! $this->query || ! $meta_key) {
            return $this;
        }

        // ensure we have data
        if (! $this->query->posts) {
            return $this;
        }

        foreach ($this->query->posts as $key => $p) {
            $this->query->posts[$key]->meta = get_post_meta($p->ID, $meta_key, true);
        }

        return $this;
    }

    /**
     * Binds multiple specified post meta values to each post object in the results.
     * This should only be run after the query has been executed.
     *
     * @WARNING
     * Depending on meta caching/preloading strategy in WordPress, this may have the N+1 query problem
     * and if we're getting multiple keys for each post then we're looking at N+K query problem
     * @TODO - if poor performance: deprecate this approach and get all the meta data in a single query
     *
     * @param array $meta_keys An array of meta keys to retrieve for each post.
     * @return self For chaining purposes.
     */
    public function bindMetaToPosts(array $meta_keys): self
    {
        // Ensure we've run the query and have keys
        if (!$this->query || empty($meta_keys)) {
            return $this;
        }

        // Ensure we have data
        if (!$this->query->posts) {
            return $this;
        }

        foreach ($this->query->posts as $key => $post) {
            foreach ($meta_keys as $meta_key) {
                $this->query->posts[$key]->{$meta_key} = get_post_meta($post->ID, $meta_key, true);
            }
        }

        return $this;
    }


    /**
     * This should only be run after the query has been executed.
     * It will attach a featured image url to each post in the result to the post object.
     * @uses wp_get_attachment_metadata()
     * @todo consider if this is the n+1 query problem or if WP caching solves it. If n+1, figure out a better solution
     * @return Collector for chaining purposes
     */
    public function bindFeaturedImgMetaToPosts(): self
    {
        // ensure we've run the query
        if (! $this->query) {
            return $this;
        }

        // ensure we have data
        if (! $this->query->posts) {
            return $this;
        }

        foreach ($this->query->posts as $key => $p) {
            $this->query->posts[$key]->feat_img_meta = wp_get_attachment_metadata(get_post_thumbnail_id($p->ID), true);
        }

        return $this;
    }

    /**
     * This should only be run after the query has been executed.
     * It will attach a featured image url to each post in the result to the post object.
     * @uses get_the_post_thumbnail_url()
     * @todo consider if this is the n+1 query problem or if WP caching solves it. If n+1, figure out a better solution
     * @return Collector for chaining purposes
     */
    public function bindFeaturedImgSrcToPosts(string $size = 'thumb'): self
    {
        // ensure we've run the query
        if (! $this->query) {
            return $this;
        }

        // ensure we have data
        if (! $this->query->posts) {
            return $this;
        }

        foreach ($this->query->posts as $key => $p) {
            $this->query->posts[$key]->feat_img_src = get_the_post_thumbnail_url($p->ID, $size);
        }

        return $this;
    }
}
