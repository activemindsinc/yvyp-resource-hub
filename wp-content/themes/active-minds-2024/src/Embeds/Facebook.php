<?php

namespace ActiveMinds\Embeds;

class Facebook
{
    public static function init()
    {
        // Embed providers
        wp_oembed_add_provider(
            '#https?://www\.facebook\.com/.*/posts/.*#i',
            'https://graph.facebook.com/v24.0/oembed_post',
            true
        );

        wp_oembed_add_provider(
            '#https?://www\.facebook\.com/reel/.*#i',
            'https://graph.facebook.com/v24.0/oembed_video',
            true
        );

        // Filters
        add_filter('oembed_fetch_url', [static::class, 'providerUrl'], 10, 3);
    }

    /**
     * @param string $provider URL of the oEmbed provider.
     * @param string $url      URL of the content to be embedded.
     * @param array  $args     Optional. Additional arguments for retrieving embed HTML.
     *                         See wp_oembed_get() for accepted arguments. Default empty.
     */
    public static function providerUrl($provider, $url, $args)
    {
        $parsed_provider = wp_parse_url($provider);

        if (
            is_array($parsed_provider) &&
            $parsed_provider['host'] === 'graph.facebook.com' &&
            (
                str_ends_with($parsed_provider['path'], '/oembed_post') ||
                str_ends_with($parsed_provider['path'], '/oembed_video')
            ) &&
            defined('META_API_TOKEN')
        ) {
            return add_query_arg([
                'access_token' => META_API_TOKEN,
            ], $provider);
        }

        return $provider;
    }
}
