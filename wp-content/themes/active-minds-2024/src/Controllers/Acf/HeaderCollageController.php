<?php

namespace ActiveMinds\Controllers\Acf;

use activeuse Timber\Timber;

class HeaderCollageController extends ComponentControllerBase
{
    public function buildComponentArgs(): void
    {
        $variant = get_sub_field('variant');
        $this->args['variant'] = $variant;

        // variant-independent fields:
        $this->args['image'] = [
            'square' => Timber::get_image(get_sub_field('square_image')),
            'rect' =>  Timber::get_image(get_sub_field('rectangular_image')), /* 3:2 AR */
        ];

        $this->args['heading'] = [
            'level' => get_sub_field('heading_level'),
            'text' => get_sub_field('heading_text'),
        ];

        $this->args['content'] = [
            'content' => get_sub_field('content'),
        ];

        // variant-dependent fields:
        switch ($this->args['variant']) {
            case "blue-dark":
                $this->args['bg_color'] = 'bg-blue-dark';
                $this->args['image']['circle'] = get_sub_field('square_image');
                $this->args['heading']['classes'] = 'text-green-light';
                $this->args['content']['classes'] = 'text-white';
                $this->args['shape'] = [
                    'upper' => [
                        'type' => 'bubbles',
                        'color' => 'text-green',
                    ],
                    'lower' => [
                        'type' => 'amplify',
                        'color' => 'text-blue-medium',
                    ],
                ];
                break;

            case "blue-light":
                $this->args['bg_color'] = 'bg-blue-light';
                $this->args['heading']['classes'] = 'text-blue';
                $this->args['content']['classes'] = 'text-gray';
                $this->args['shape'] = [
                    'upper' => [
                        'type' => 'triangles',
                        'color' => 'text-green',
                    ],
                    'lower' => [
                        'type' => 'rainbow',
                        'color' => 'text-blue-medium',
                    ],
                ];
                break;

            case "green-light":
                $this->args['bg_color'] = 'bg-green-light';
                $this->args['heading']['classes'] = 'text-gray';
                $this->args['content']['classes'] = 'text-gray';
                $this->args['shape'] = [
                    'upper' => [
                        'type' => 'vertical-zigzag',
                        'color' => 'text-green',
                    ],
                    'lower' => [
                        'type' => '3-stars',
                        'color' => 'text-blue-medium',
                    ],
                ];
                break;

            case "white":
                $this->args['bg_color'] = 'bg-white';
                $this->args['heading']['classes'] = 'text-blue';
                $this->args['content']['classes'] = 'text-gray';
                $this->args['shape'] = [
                    'upper' => [
                        'type' => 'star',
                        'color' => 'text-green',
                    ],
                    'lower' => [
                        'type' => 'pop',
                        'color' => 'text-blue-medium',
                    ],
                ];
                break;

            case "white-single-image":
                $this->args['bg_color'] = 'bg-white';
                $this->args['heading']['classes'] = 'text-blue';
                $this->args['content']['classes'] = 'text-gray';
                $this->args['shape'] = [
                    'type' => 'triangles',
                    'color' => 'text-blue-medium',
                ];
                break;
        }

        $this->args['has_single_image'] = str_ends_with($variant, '-single-image');
    }

    public function loadContainer(): void
    {
        $this->useFullWidthContainer();
    }
}
