<?php

namespace ActiveMinds\Controllers\Acf;


use activeclass CtaButtonController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {

        $this->args['variant'] = get_sub_field('variant', false) ?? "md";
        $btn_color = get_sub_field('btn_color', false);
        $color_classes = null;
        if (!in_array($this->args['variant'], ['text', 'text-highlight'])) {
            $color_classes = match($btn_color) {
                'blue-medium' => 'text-white bg-blue-medium hover:bg-blue-dark',
                'green-medium' => 'text-gray bg-green-medium hover:bg-green-dark',
                'green-dark' => 'text-gray bg-green-dark hover:bg-green-medium',
                'outline-blue' => 'bg-transparent text-blue-dark border-blue-dark border-[2px] hover:border-blue-light',
                'outline-white' => 'bg-transparent text-white border-white border-[2px] hover:bg-white hover:border-gray hover:text-gray',
                'outline-gray' => 'bg-transparent text-gray border-gray border-[2px] hover:border-black',

                // default = bg-blue-dark
                default => 'text-white bg-blue-dark hover:bg-blue-medium',
            };
        }

        $this->args['btn'] = [
            'color_classes' => "$color_classes",
            'link' => get_sub_field('link') ?? [
                'url' => '#',
                'target' => '_self',
                'title' => '',
            ],
        ];

        // force 3rd-party URLs to new target and show external URL icon
        if (is_array($this->args['btn']['link'])) $this->handleExternalLink($this->args['btn']['link']);
    }
}