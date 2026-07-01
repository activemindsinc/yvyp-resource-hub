<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse \src\Collectors\Collector;
use \src\Taxonomies\ResourceHubTax;


class ListResourcesController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['heading'] = [
            'text' => get_sub_field('heading_text'),
            'level' => get_sub_field('heading_level'),
        ];

        $this->args['content'] = get_sub_field('content');
        $this->args['wysiwyg_classes'] = $this->getWysiwygClasses();

        $page = get_query_var('paged') ? get_query_var('paged') : 1;
        $excluded_posts = get_sub_field('excluded_posts');
        $hub = get_sub_field('resource_hub');
        if ($hub instanceof \WP_Term) {
            $hub = $hub->slug;
        }

        // TODO: the posts per page is quite high at the moment
        // to avoid pagination needs since the design doesn't yet accommodate
        // pagination on resources  
        $query = (new Collector())
            ->postsPerPage(50) 
            ->paged($page)
            ->withPostStatus('publish')
            ->withPostType('post')
            ->withoutIDs(is_array($excluded_posts) ?: [])
            ->withSimpleTaxQuery(tax_name: ResourceHubTax::TAX_SLUG, terms: $hub)
            ->order('publish_date', 'desc')
            ->get();

        $this->args['posts'] = array_map('Timber::get_post', $query->posts);
        $this->args['pagination'] = [
            'base_url' => get_blog_page_url(),
            'current' => $page,
            'total' => $query->max_num_pages,
            'prev_page' => $page > 1 ? $page - 1 : null,
            'next_page' => $page < $query->max_num_pages ? $page + 1 : null,
        ];
    }
}