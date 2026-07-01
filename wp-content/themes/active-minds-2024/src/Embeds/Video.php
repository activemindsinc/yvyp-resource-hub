<?php

namespace ActiveMinds\Embeds;

class Video
{
    public static function init()
    {
        add_filter('embed_oembed_html', [static::class, 'wrapOembedHtml'], 10, 2);
    }

    /**
     * Wraps video embeds using 16:9 aspect ratio in div with `.responsive-video`
     * to apply needed styles.
     */
    public static function wrapOembedHtml($html, $url)
    {
        $parsed_domain = strtolower(wp_parse_url($url, PHP_URL_HOST));
        $domains = ['youtube.com', 'youtu.be', 'vimeo.com'];

        foreach ($domains as $domain) {
            // Check if embed url ends with domain to account for `www.` prefix.
            if (str_ends_with($parsed_domain, $domain)) {
                $html = '<div class="responsive-video">' . $html . '</div>';
            }
        }

        return $html;
    }
}
