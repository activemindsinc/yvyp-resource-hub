<?php

namespace ActiveMinds\Controllers\Acf;


use activeuse Timber\Timber;


class HeaderHeroWithGradientController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');;

        $this->args['image'] = Timber::get_image(get_sub_field('image'));
        $this->args['heading'] = [
            'level' => get_sub_field('heading_level'),
            'text' => get_sub_field('heading_text'),
            'size' => get_sub_field('heading_size'),
        ];

        $this->args['content'] = [
            'content' => get_sub_field('content'),
        ];

        $pcta = get_sub_field('primary_cta');
        if ($pcta) {
            $this->args['primary_cta_btn'] = [
                'color_classes' => 'block lg:inline-block text-gray bg-green-medium hover:bg-green-dark',
                'link' => $pcta,
            ];
            $this->handleExternalLink($this->args['primary_cta_btn']['link']);

        } else {
            $this->args['primary_cta_btn'] = null;
        }

        $scta = get_sub_field('secondary_cta');
        if ($scta) {
            $this->args['secondary_cta_btn'] = [
                'color_classes' => 'text-white',
                'link' => $scta,
            ];
            $this->handleExternalLink($this->args['secondary_cta_btn']['link']);
        } else {
            $this->args['secondary_cta_btn'] = null;
        }

    }

    public function loadContainer(): void
    {
        $variant = get_sub_field('variant');
        if ($variant !== "inline") {
            // force full-width for the hero
            $this->useFullWidthContainer();
        } else {
            parent::loadContainer();
        }
    }
}