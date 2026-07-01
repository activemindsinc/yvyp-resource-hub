<?php

namespace ActiveMinds\Controllers\Pages;

use \src\Taxonomies\TypeTax;
use Timber\Timber;

class SearchController
{
    public function renderHeader(): void
    {
        $args = [
            'heading' => [
                'level' => 1,
                'text' => __('Search Results', 'am2024'),
                'bg_class' => 'bg-green-light',
                'color_class' => 'text-grey',
            ],
            'hero_bg_class' => 'bg-blue-light mb-xl',
            'shape' => [
                'type' => 'bubbles',
                'color' => 'text-blue-medium',
            ],
        ];

        get_component('header/highlighted-heading', 'hero', $args);
    }

    public function renderSearchResult(int $post_id): void
    {
        $post = Timber::get_post($post_id);

        $primary_term = match ($post->post_type) {
            'post' => $post->primary_term(TypeTax::TAX_SLUG)?->name,
            default => null,
        };

        $post_type_label = get_post_type_object($post->post_type)?->labels->singular_name ?? '';

        $post_date = match ($post->post_type) {
            'post' => get_the_date('F j, Y', $post_id),
            default => '',
        };

        $args = [
            'card' => [
                'bg_classes' => '',
                'color_classes' => '',
                'link' => [
                    'url' => $post->link(),
                    'target' => '_self',
                ],
                'eyebrow' => $primary_term ?? $post_type_label,
                'title' => get_the_title($post_id),
                'date' => $post_date,
                'content' => get_the_excerpt($post_id),
                'image' => $post->thumbnail(),
            ]
        ];

        get_component('card/search-result', '', $args);
    }

    public function renderPagination(): void
    {
        global $wp_query;

        $args = [
            'pagination' => [
                'current' => get_query_var('paged') ? get_query_var('paged') : 1,
                'next_link' => \get_next_posts_page_link(),
                'prev_link' => \get_previous_posts_page_link(),
                'total' => $wp_query->max_num_pages,
            ],
        ];

        get_component('../molecules/pagination/arrows', 'simple', $args);
    }
}
