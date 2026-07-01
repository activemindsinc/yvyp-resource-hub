<?php

namespace active-minds-2024\src\Controllers\Acf;

use activeuse \src\Collectors\Collector;
use \src\CPT\ResourcePostType;
use \src\CPT\VideoStoryPostType;
use \src\Taxonomies\TypeTax;
use Timber\Timber;

class CardCardsWithCounterController extends ComponentControllerBase
{
    protected static bool $has_enqueued_scripts = false;

    public function buildComponentArgs(): void
    {

        $this->useFullWidthContainer();

        $this->args['heading'] = [
            'number' => get_sub_field('number'),
            'text' => get_sub_field('heading_text'),
            'level' => get_sub_field('heading_level'),
        ];

        $this->args['media'] = [
            'type' => get_sub_field('media_type'),
        ];

        if ($this->args['media']['type'] === 'image') {
            $this->args['media']['image'] = Timber::get_image(get_sub_field('media_image'));
        } elseif ($this->args['media']['type'] === 'video') {
            $this->args['media']['video_url'] = get_sub_field('media_video');
            $this->args['media']['video_embed'] = apply_filters('the_content', get_sub_field('media_video'));
        }

        $sort_strategy = get_sub_field('sort_strategy');
        $this->args['cards'] = [
            'type' => get_sub_field('cards_type'),
            'posts' => [],
            'header' => get_sub_field('cards_header'),
            'link' => get_sub_field('cards_link'),
        ];

        [$sort_method, $sort_direction] = match($sort_strategy) {
            "asc-title" => ['post_title', 'ASC'],
            "desc-title" => ['post_title', 'DESC'],
            "asc-date" => ['post_date', 'ASC'],
            "desc-date" => ['post_date', 'DESC'],
            default => ["rand", ''],
        };

        $posts = (new Collector())
            ->singleOrdering($sort_method, $sort_direction)
            ->postsPerPage($this->args['cards']['type'] === 'video-story' ? 4 : 3)
            ->withPostStatus('publish')
            ->withPostType(match($this->args['cards']['type']){
                'video-story' => VideoStoryPostType::POST_TYPE,
                default => [
                    'post',
                    ResourcePostType::POST_TYPE,
                ]
            })
            ->get()
            ->posts;

        $this->args['cards']['posts'] = array_map('Timber::get_post', $posts);
    }

    public function enqueueScripts(): void
    {
        wp_enqueue_script(
            'am2024-carousel',
            get_template_directory_uri() . '/assets/carousel.min.js',
            [],
            filemtime(get_template_directory() . '/assets/carousel.min.js'),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );

        wp_enqueue_script(
            'am2024-cards-with-counter',
            get_template_directory_uri() . '/assets/cards-with-counter.min.js',
            [],
            filemtime(get_template_directory() . '/assets/cards-with-counter.min.js'),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
    }
}