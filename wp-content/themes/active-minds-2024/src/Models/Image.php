<?php

// phpcs:disable PSR1.Methods.CamelCapsMethodName.NotCamelCaps

namespace ActiveMinds\Models;

class Image extends \Timber\Image
{
    public function loading_attrs(array $attr = [], string $context = 'wp_get_attachment_image'): array
    {
        // Width and height need to be provided to `wp_get_loading_optimization_attributes`
        // for it to work correctly.
        $default_attr = [
            'src' => $this->src(),
            'width' => $this->width(),
            'height' => $this->height(),
        ];

        $attr = wp_parse_args($attr, $default_attr);
        return wp_get_loading_optimization_attributes('img', $attr, $context);
    }
}
