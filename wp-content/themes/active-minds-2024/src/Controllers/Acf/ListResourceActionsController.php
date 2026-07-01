<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse \src\Collectors\Collector;
use \src\CPT\ResourcePostType;
use \src\Taxonomies\ResourceHubTax;
use \src\Taxonomies\TopicTax;


class ListResourceActionsController extends ComponentControllerBase
{
    protected static bool $has_enqueued_scripts = false;

    public function buildComponentArgs(): void
    {
        /* Fields:
        - heading_text*
        - heading_level*
        - lead_text
        - slider_tooltip*
        - slider_default_value*
        */

        $this->useFullWidthContainer();

        $this->args['heading'] = [
            'text' => get_sub_field('heading_text'),
            'level' => get_sub_field('heading_level'),
        ];

        $this->args['lead_text'] = get_sub_field('lead_text');
        $this->args['slider_tooltip'] = get_sub_field('slider_tooltip');
        $this->args['slider_default_value'] = get_sub_field('slider_default_value');
        $this->args['slider_default_numeric_value'] = match($this->args['slider_default_value']) {
            "hours" => 1,
            "days" => 2,
            "weeks" => 3,
            default => 0,
        };

        $this->args['posts'] = $this->getActions( !empty($_REQUEST['clearActionsCache']) );
    }


    /**
     * Get actions from transient or rebuild if necessary.
     * @param bool $bypass_cache set to true to bypass the cache and rebuild actions
     */
    private function getActions(bool $bypass_cache = false): array
    {
        if (! $bypass_cache) {
            $cached_actions = get_transient('list_resource_actions');

            if ($cached_actions !== false) {
                return $cached_actions;
            }
        }

        $options = get_field('resources_settings', 'options');
        $actions = $this->collectActions();
        set_transient('list_resource_actions', $actions, $options['actions_cache_ttl'] ?? DAY_IN_SECONDS);

        return $actions;
    }


    /**
     * Collect actions from the database.
     */
    private function collectActions(): array
    {
        $collector = (new Collector())
            ->postsPerPage(-1)
            ->withPostStatus('publish')
            ->withPostType([
                'post',
                ResourcePostType::POST_TYPE,
            ])
            ->withMetaQuery([
                'key' => 'show_action',
                'value' => '1',
                'compare' => '=',
//                'type' => 'NUMERIC',
            ])
            ->order('rand', 'desc');

        $query = $collector->get();

        if (empty($query->posts)) {
            return [];
        }

        $collector->bindMetaToPosts([
//            'action_details',
            'action_details_duration_type',
            'action_detailslando_description',
        ]);
        foreach ($query->posts as &$post) {
            $post = \Timber\Timber::get_post($post);
            $post->primary_rh_term = $post->primary_term(ResourceHubTax::TAX_SLUG);
            $post->show_action_link = true;
        }
        unset($post);

        return array_map('Timber::get_post', $query->posts);
    }


    public function enqueueScripts(): void
    {
        wp_enqueue_script(
            'am2024-list-resource-actions',
            get_template_directory_uri() . '/assets/list-resource-actions.min.js',
            [],
            filemtime(get_template_directory() . '/assets/list-resource-actions.min.js'),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
    }
}