<?php

namespace ActiveMinds\Hooks;

use ActiveMinds\CPT\EventPostType;
use \src\CPT\ResourcePostType;

class Media
{
    public static function init(): void
    {
        add_filter('wp_omit_loading_attr_threshold', [static::class, 'setOmitLoadingAttrThreshold']);
    }

    public static function setOmitLoadingAttrThreshold($threshold): int
    {
        $single_header_image_post_types = ['post', EventPostType::POST_TYPE, ResourcePostType::POST_TYPE];
        $current_post_type = get_post_type();

        // TODO: add support for taxonomy term archives that use the page builder
        if ($current_post_type === 'page') {
            // Uses page builder for header.
            $layouts = get_field_object('layouts');

            if ($layouts) {
                $idx = 0;
                $image_threshold = 0;

                // TODO: add support for images within WYSIWYG components
                // TODO: add support for split components
                // Check up to the first 2 layouts: header and first content row
                while ($idx < 2) {
                    // $layouts['value'] contains an array of layouts set for the page.
                    $layout_name = $layouts['value'][$idx]['acf_fc_layout'] ?? '';

                    if ($layout_name) {
                        // $layouts['layouts'] contains the field objects for all page builder layouts.
                        $image_fields = self::getImageFieldNames($layouts['layouts'], $layout_name);

                        foreach ($image_fields as $field_name) {
                            $has_image = isset($layouts['value'][$idx][$field_name])
                                && $layouts['value'][$idx][$field_name];

                            if ($has_image) {
                                $image_threshold += 1;
                            }
                        }
                    }

                    $idx += 1;
                }

                return $image_threshold;
            }
        } elseif (in_array($current_post_type, $single_header_image_post_types, true)) {
            // Templates that use a single header image.
            return 1;
        }

        return $threshold;
    }

    protected static function getImageFieldNames(array $layout_objects, string $layout_name): array
    {
        $field_names = [];

        // Find the field object that matchs the specified page builder layout name.
        $layout_field = array_find($layout_objects, function ($field_obj) use ($layout_name) {
                return $field_obj['name'] === $layout_name;
        });

        if ($layout_field && isset($layout_field['sub_fields'])) {
            // Find all of the image sub-fields for the layout: usually 'image', but not always.
            foreach ($layout_field['sub_fields'] as $sub_field) {
                if ($sub_field['type'] === 'image') {
                    $field_names[] = $sub_field['name'];
                }
            }
        }

        return $field_names;
    }
}
