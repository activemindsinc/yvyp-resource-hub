<?php

namespace active-minds-2024\src\Controllers\Acf;


use activeuse Timber\Timber;


class CardSingleCardController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        // TODO: add support for read more/less accordion

        /*
         * Variant types:
             * shape : Card with shape/icon
             * img-sq : Card with a square image
             * img-rect : Card with a rectangular image
             * text : Only text
         */
        $this->args['variant'] = get_sub_field('variant', false);
        $card_bg_class = get_sub_field('card_bg_color');
        $link = get_sub_field('cta');
        if ($this->args['variant'] === "img-sq" || $this->args['variant'] === "img-rect") {
            $image = [
                'image' => Timber::get_post(get_sub_field('image')),
                'shape' => $this->args['variant'] === "img-sq" ? "square" : "rect",
                'image_order' =>   get_sub_field('image_side') === "left" ?
                    "order-1" :           // pb-sm md:pb-0 md:pr-lg" :  // img on left
                    "order-1 md:order-2", // pb-sm md:pb-0 md:pl-lg",   // img on right
                'content_order' => get_sub_field('image_side') === "left" ?
                    "order-2" :           // content right (image left)
                    "order-2 md:order-1", // content left (image right)
            ];

        } else {
            $image = null;
        }

        $this->args['card'] = [
            'variant' => $this->args['variant'],
            'is_linked' => !empty($link) && !empty($link['url']),
            'bg_class' => match($card_bg_class) {
                'bg-white',
                'bg-green-light/50',
                'bg-blue-light/50' => "$card_bg_class py-sm px-sm md:py-lg md:px-lg rounded-sm",

                default => $card_bg_class,
            },
            'shape' => $this->args['variant'] === "shape" ? [
                'type' =>  get_sub_field('square_shape'),
                'color' => 'text-blue-medium',
                'side' => get_sub_field('shape_side'),
            ] : null,
            'image' => $image,
            'heading' => [
                'level' => get_sub_field('heading_level') ?? '2',
                'color_class' => match($card_bg_class) {
                    'bg-green-light/50' => 'text-gray',
                    default => 'text-blue-dark',
                },
                'text' => get_sub_field('heading_text'),
            ],
            'content' => [
                'classes' => $this->getWysiwygClasses($card_bg_class),
                'content' => get_sub_field('content'),
                'show_read_more' => get_sub_field('show_read_more'),
            ],
            'link' => get_sub_field('cta'),
            'btn_color_classes' => match($card_bg_class) {
                'bg-green-light/50' => 'bg-transparent text-gray border-gray border-[2px] hover:border-black',
                default => 'bg-transparent text-blue-dark border-blue-dark border-[2px] hover:border-blue-light',
            },
        ];

        // force 3rd-party URLs to new target and show external URL icon
        if (is_array($this->args['card']['link'])) $this->handleExternalLink($this->args['card']['link']);
    }
}