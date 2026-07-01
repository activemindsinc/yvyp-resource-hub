<?php

namespace ActiveMinds\Controllers\Pages;

use Timber\Timber;
use WP_Post;


abstract class PageControllerBase
{
    /**
     * @var WP_Post|array|null $post_object  the post object that this page represents
     */
    protected ?WP_Post $post_object = null;

    /**
     * @var array $common_args the args that are used across the components this controller renders
     */
    protected array $common_args = [];

    public function __construct(WP_Post $object = null)
    {
        $this->post_object = $object ?? get_post();
        $this->common_args['context'] = Timber::context();
    }

    abstract public function renderFullPage(): void;

    protected function renderPageBuilder(): void
    {
        get_template_part('page-builder');
    }

}