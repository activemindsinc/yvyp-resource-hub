<?php

namespace ActiveMinds\Controllers\Traits;

trait WysiwygTrait
{
    public function getWysiwygClasses(string $bg_color = "", string $classes = ""): string
    {
        $classes .= " wysiwyg lg:wysiwyg-lg";

        switch ($bg_color) {
            case "bg-blue":
            case "bg-blue-dark":
            case "bg-blue-dark/85":
            case "bg-blue-dark/75":
            case "bg-blue-dark/50":
                $classes .= " wysiwyg-lightText";
                break;
        }

        return $classes;
    }
}
