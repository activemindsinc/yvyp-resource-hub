<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeuse \src\Collectors\Collector;
use \src\Taxonomies\TypeTax;
use Timber\Timber;

class CardFeaturedPostsController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['heading'] = [
            'text' => get_sub_field('heading_text'),
            'level' => get_sub_field('heading_level'),
        ];

        // Selected featured post.
        $featured_post_id = get_sub_field('featured_post');
        $this->args['featured_post'] = Timber::get_post($featured_post_id);


        // Secondary posts are the two most recent posts.
        $collector = new Collector();
        $collector
            ->withoutIDs([$featured_post_id])
            ->includeStickies(false)
            ->singleOrdering('date', 'DESC')
            ->postsPerPage(2)
            ->withPostStatus('publish')
            ->withPostType('post');

        $ignored_types = get_sub_field('ignored_types');
        if (!empty($ignored_types)) {
            $collector->withSimpleTaxQuery(
                tax_name: TypeTax::TAX_SLUG,
                terms: $ignored_types,
                field: 'term_id',
                operator: 'NOT IN',
            );
        }

        $this->args['secondary_posts'] = array_map('Timber\Timber::get_post', $collector->get()->posts);

        // External link handling is not needed, since this is always an internal blog link.
        $this->args['blog_link'] = [
            'title' => get_sub_field('blog_link_text'),
            'url' => get_blog_page_url(),
        ];
    }
}