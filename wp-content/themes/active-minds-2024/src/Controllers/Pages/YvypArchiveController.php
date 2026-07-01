<?php

namespace active-minds-2024\src\Controllers\Pages;

use \src\Controllers\Traits\ResourceCardTrait;
use \src\CPT\VideoStoryPostType;
use Timber\Timber;

class YvypArchiveController
{
    use ResourceCardTrait;

    protected int $heading_level = 2;

    public static array $settings;

    public function __construct()
    {
        static::$settings = get_field('resources_settings', 'options');
    }

    public function getBreadcrumbs(): array
    {
        if (is_post_type_archive(VideoStoryPostType::POST_TYPE)) {
            return [
                static::$settings['yvyp_breadcrumb'],
                static::$settings['video_stories_breadcrumb'],
            ];
        }

        return [
            static::$settings['yvyp_breadcrumb'],
            [
                'title' => get_queried_object()->name,
                'url' => get_term_link(get_queried_object(), get_queried_object()->taxonomy),
            ],
        ];
    }

    public function renderHeader(): void
    {
        $args = [
            'breadcrumbs' => $this->getBreadcrumbs(),
            'breadcrumb_yvyp_logo' => Timber::get_image(static::$settings['breadcrumb_yvyp_logo']),
        ];

        get_component('header/yvyp-archive-header', '', $args);
    }

    public function transformCardData(array $posts): array
    {
        return array_map(
            [$this, 'mapCardFromPostId'],
            $posts,
        );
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

    public function renderFooter(): void
    {
        if (static::$settings['show_cta']) {
            get_component('footer/yvyp-footer', '', [
                'cta_image' => Timber::get_image(static::$settings['cta_image']),
                'cta_text' => static::$settings['cta_text'],
                'cta_link' => static::$settings['cta_link'],
            ]);
        }
    }
}
