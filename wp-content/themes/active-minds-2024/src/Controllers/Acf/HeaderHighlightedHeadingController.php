<?php

namespace ActiveMinds\Controllers\Acf;


use activeuse Timber\Timber;


class HeaderHighlightedHeadingController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');;

        if ($this->args['variant'] === "hero" || $this->args['variant'] === "hero-with-image") {
            $bg_color = $this->args['variant'] === "hero"
                ? get_sub_field('hero_background_color')
                : get_sub_field('hero_with_image_background_color');
            $this->args['hero_bg_class'] = $bg_color;
            $this->args['image'] = ($img = get_sub_field('image')) ? Timber::get_image($img) : null;
            $this->args['heading'] = [
                'bg_class' => 'bg-green-light',
                'color_class' => 'text-gray',
            ];

            $this->args['shape'] = [
                'color' => match ($bg_color) {
                    'bg-blue-medium' => 'text-blue-dark',
                    default => 'text-blue-medium',
                },
            ];

        } else if ($this->args['variant'] === "image") {
            $bg_color = get_sub_field('image_background_color');
            $this->args['hero_bg_class'] = $bg_color;
            $this->args['heading'] = [
                'bg_class' => 'bg-green-light',
                'color_class' => 'text-gray',
            ];

            $this->args['shape'] = [
                'color' => match ($bg_color) {
                    'bg-blue-medium' => 'text-blue-dark',
                    default => 'text-blue-medium',
                },
            ];

        } else {
            $heading_bg_color = get_sub_field('heading_background_color');
            $this->args['heading'] = [
                'bg_class' => $heading_bg_color,
                'color_class' => match($heading_bg_color) {
                    'bg-blue-dark' => 'text-green-light',
                    default => 'text-gray',
                },
            ];

            $this->args['shape'] = [
                'color' => match($heading_bg_color) {
                    'bg-blue-dark' => 'text-green-light',
                    default => 'text-blue-medium',
                },
            ];
        }

        // settings not impacted by variant
        $this->args['heading']['level'] = get_sub_field('heading_level');
        $this->args['heading']['text'] = get_sub_field('heading_text');
        $this->args['shape']['type'] = get_sub_field('narrow_rect_shape');

        // backwards compatability support for older variant that only had lead content support
        $this->args['content'] = [
            'content' => get_sub_field('content'), // LEAD content
        ];

        // new compatability for wysiwyg
        $this->args['content_wysiwyg'] = [
            'classes' => $this->getWysiwygClasses(),
            'content_wysiwyg' => get_sub_field('content_wysiwyg'),
        ];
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