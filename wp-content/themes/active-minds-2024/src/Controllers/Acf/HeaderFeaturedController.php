<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse Timber\Timber;

class HeaderFeaturedController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $hero_image_id = get_sub_field('hero_image');

        if ($hero_image_id) {
            $this->args['hero_image'] = Timber::get_post($hero_image_id);
        }

        $this->args['heading'] = [
            'text' => get_sub_field('heading_text'),
            'level' => get_sub_field('heading_level') ?? 1,
        ];

        $this->args['subheading'] = get_sub_field('subheading');

        $this->args['content'] = get_sub_field('content');

        $this->args['primary_cta'] = get_sub_field('primary_cta');
        $this->args['secondary_cta'] = get_sub_field('secondary_cta');
    }
}
