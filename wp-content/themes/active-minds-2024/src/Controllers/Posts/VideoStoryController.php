<?php

namespace ActiveMinds\Controllers\Posts;

use \src\Collectors\Collector;
use \src\CPT\ResourcePostType;
use \src\CPT\VideoStoryPostType;
use \src\Embeds\Video;
use \src\Models\VideoStory;
use \src\Taxonomies\ResourceHubTax;
use \src\Taxonomies\TopicTax;
use Timber\Timber;

class VideoStoryController
{
    public VideoStory $story;
    public static array $settings;
    public static bool $has_enqueued_scripts = false;

    public function __construct(int $story_id)
    {
        $this->story = Timber::get_post($story_id);
        static::$settings = get_field('resources_settings', 'options');
        if (method_exists($this, 'enqueueScripts') && !self::$has_enqueued_scripts) {
            // Component is loaded after wp_enqueue_scripts action is completed,
            // so enqueue when footer is loaded. `'in_footer'` arg must be `true`.
            add_action('wp_footer', [$this, 'enqueueScripts']);
            self::$has_enqueued_scripts = true;
        }
    }

    public function getBreadcrumbs(): array
    {
        return [
            static::$settings['yvyp_breadcrumb'],
            static::$settings['video_stories_breadcrumb'],
        ];
    }

    public function getMoreStories(): array
    {
        // Use "Yet Another Related Posts Plugin" if available.
        if (function_exists('yarpp_get_related')) {
            $related = \yarpp_get_related([
                'post_type' => VideoStoryPostType::POST_TYPE,
                'show_pass_post' => false,
                'show_sticky_posts' => true,
                'past_only' => false,
                'recent' => false,
                'weight' => [
                    'title' => 2,
                    'tax' => [
                        TopicTax::TAX_SLUG => 1,
                    ],
                ],
                'threshold' => 1,
                'limit' => 4,
                'order' => 'score DESC',
            ], $this->story->ID);

        } else {
            // Fall back to a simple query.
            $query = (new Collector())
                ->postsPerPage(4)
                ->withPostStatus('publish')
                ->withPostType(VideoStoryPostType::POST_TYPE)
                ->withoutIDs([$this->story->ID])
                ->order('publish_date', 'desc');

            // Find resources in the same topic, if possible.
            $primary_term = $this->story->primary_term(TopicTax::TAX_SLUG);

            if ($primary_term) {
                $query->withSimpleTaxQuery(
                    ResourceHubTax::TAX_SLUG,
                    $primary_term->slug
                );
            }

            $related = $query->get()->posts;
        }

        if (count($related) < 4) {
            // add any random resources
            $query = (new Collector())
                ->postsPerPage(4 - count($related))
                ->withPostStatus('publish')
                ->withPostType(VideoStoryPostType::POST_TYPE)
                ->withoutIDs([
                    array_walk($related, static fn($post) => $post->ID),
                ])
                ->order('rand', 'desc');
            $related += $query->get()->posts;
        }

        return array_map('Timber::get_post', $related);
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
    }
}
