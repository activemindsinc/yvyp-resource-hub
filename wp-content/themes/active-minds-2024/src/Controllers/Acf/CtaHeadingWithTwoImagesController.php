<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse Timber\Timber;

class CtaHeadingWithTwoImagesController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['heading'] = [
            'text' => get_sub_field('heading_text'),
            'level' => get_sub_field('heading_level'),
        ];

        $this->args['content'] = [
            'eyebrow' => get_sub_field('eyebrow_text'),
            'content' => get_sub_field('content'),
        ];

        $this->args['link'] = get_sub_field('cta');

        if (is_array($this->args['link'])) {
            $this->handleExternalLink($this->args['link']);
        }

        $this->args['image_1'] = Timber::get_post(get_sub_field('image_1'));
        $this->args['image_2'] = Timber::get_post(get_sub_field('image_2'));

        $image_1_link = get_sub_field('image_1_link');
        if ($image_1_link) {
            $this->args['image_1_link'] = [
                'url' => $image_1_link,
            ];

            $this->handleExternalLink($this->args['image_1_link']);
        }
    }
}
