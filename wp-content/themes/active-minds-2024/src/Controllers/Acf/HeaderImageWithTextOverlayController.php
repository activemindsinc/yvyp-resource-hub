<?php

namespace active-minds-2024\src\Controllers\Acf;


use activeuse Timber\Timber;


class HeaderImageWithTextOverlayController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $this->args['variant'] = get_sub_field('variant');
        $bg_color = get_sub_field('background_color');
        $text_color_class = match($bg_color) {
            'bg-blue-dark/85' => 'text-white',
            default => 'text-gray',
        };

        if ($this->args['variant'] !== "quotation") {
            $this->args['heading'] = [
                'level' => get_sub_field('heading_level') ?? '2',
                'classes' => match ($this->args['variant']) {
                    'callout' => "typo-titleLG order-2 $text_color_class",
                    default => "typo-titleXL order-1 $text_color_class",
                },
                'text' => get_sub_field('heading_text'),
            ];

            $this->args['content'] = [
                'content' => get_sub_field('content'),
                'classes' => match ($this->args['variant']) {
                    'callout' => $this->getWysiwygClasses($bg_color, "order-1 $text_color_class"),
                    default => $this->getWysiwygClasses($bg_color, "order-2 $text_color_class"),
                },
            ];
        }

        if ($this->args['variant'] === "quotation") {
            $this->args['quotation'] = [
                'quotation' => get_sub_field('quotation'),
                'attribution' => get_sub_field('attribution'),
                'classes' => $text_color_class,
            ];
        }

        if ($this->args['variant'] === "split") {
            $this->args['split_column_image'] = Timber::get_image(get_sub_field('split_column_image'));
            $this->args['heading']['classes'] .= " mb-[16px]";
        }

        if ($this->args['variant'] === "cta") {
            $this->args['cta'] = [
                'link' => get_sub_field('cta'),
                'color_classes' => match($bg_color) {
                    'bg-blue-dark/85' => 'text-gray bg-green-medium hover:bg-green-dark',
                    default => 'text-white bg-blue-dark hover:bg-blue-medium',
                },
            ];
            if (is_array($this->args['cta']['link'])) {
                $this->handleExternalLink($this->args['cta']['link']);
            }
        }

        $this->args['background'] = [
            'bg_class' => $bg_color,
            'desktop_image' => Timber::get_post(get_sub_field('background_image_desktop')),
            'has_mobile_image' => !empty(get_sub_field('background_image_mobile')),
            'stack_image_mobile' => get_sub_field('stack_image_on_mobile'),
        ];
        $this->args['background']['mobile_image'] = $this->args['background']['has_mobile_image']
            ? Timber::get_post(get_sub_field('background_image_mobile'))
            :  $this->args['background']['desktop_image'];

    }
}