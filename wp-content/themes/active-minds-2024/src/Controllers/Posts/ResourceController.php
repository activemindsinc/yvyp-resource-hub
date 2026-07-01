<?php

namespace ActiveMinds\Controllers\Posts;

use \src\Collectors\Collector;
use \src\Controllers\Traits\ResourceCardTrait;
use \src\CPT\ResourcePostType;
use \src\CPT\VideoStoryPostType;
use \src\Models\Resource;
use \src\Taxonomies\ResourceHubTax;
use \src\Taxonomies\TopicTax;
use Timber\Timber;

class ResourceController
{
    use ResourceCardTrait;

    public Resource $resource;
    public static array $settings;
    public static bool $has_enqueued_scripts = false;

    public function __construct(int $resource_id)
    {
        $this->resource = Timber::get_post($resource_id);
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
        $term_hierarchy = $this->resource->primary_term_hierarchy(ResourceHubTax::TAX_SLUG) ?? [];

        return array_map(
            function ($term) {
                return [
                    'title' => $term->name,
                    'url' => get_term_link($term, $term->taxonomy),
                ];
            },
            $term_hierarchy
        );
    }

    public function getActionHeading(): string|null
    {
        return static::$settings['action_heading'];
    }

    public function getRelatedResources(): array
    {
        $ppp = 3;

        // Use "Yet Another Related Posts Plugin" if available.
        if (function_exists('yarpp_get_related')) {
            $related = \yarpp_get_related([
                'post_type' => ResourcePostType::POST_TYPE,
                'show_pass_post' => false,
                'show_sticky_posts' => true,
                'past_only' => false,
                'recent' => false,
                'weight' => [
                    'title' => 2,
                    'tax' => [
                        TopicTax::TAX_SLUG => 1,
                        ResourceHubTax::TAX_SLUG => 1,
                    ],
                ],
                'threshold' => 1,
                'limit' => $ppp,
                'order' => 'score DESC',
            ], $this->resource->ID);
        } else {
            // Fall back to a simple query.
            $query = (new Collector())
            ->postsPerPage($ppp)
            ->withPostStatus('publish')
            ->withPostType(ResourcePostType::POST_TYPE)
            ->withoutIDs([$this->resource->ID])
            ->order('publish_date', 'desc');

            // Find resources in the same resource hub, if possible.
            $primary_term = $this->resource->primary_term(ResourceHubTax::TAX_SLUG);

            if ($primary_term) {
                $query->withSimpleTaxQuery(
                    ResourceHubTax::TAX_SLUG,
                    $primary_term->slug
                );
            }

            $related = $query->get()->posts;
        }

        // ensure we have at least 4
        if (count($related) < $ppp) {
            // add any random resources
            $query = (new Collector())
                ->postsPerPage($ppp - count($related))
                ->withPostStatus('publish')
                ->withPostType(ResourcePostType::POST_TYPE)
                ->withoutIDs([
                    array_walk($related, static fn($post) => $post->ID),
                ])
                ->order('rand', 'desc');
            $related += $query->get()->posts;
        }

        $resource_cards = array_map(
            [$this, 'mapCardFromPostId'],
            array_map(static fn($post) => $post->ID, $related),
        );


        return [
            'posts' => array_map('Timber::get_post', $related),
            'cards' => $resource_cards,
        ];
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
            'am2024-resource',
            get_template_directory_uri() . '/assets/resource.min.js',
            [],
            filemtime(get_template_directory() . '/assets/resource.min.js'),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
    }

}
