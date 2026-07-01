<?php

namespace active-minds-2024\src\Embeds;

class Threads
{
    public static function init()
    {
        // Embed providers
        wp_oembed_add_provider(
            '#https?://www\.threads\.com/.*/post/.*#i',
            'https://graph.threads.net/v1.0/oembed',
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
            $parsed_provider['host'] === 'graph.threads.net' &&
            str_ends_with($parsed_provider['path'], '/oembed') &&
            defined('THREADS_API_TOKEN')
        ) {
            $query = [];

            // Parse the API call's query string to inspect values.
            if ($parsed_provider['query']) {
                wp_parse_str($parsed_provider['query'], $query);
            }

            // API response returns an error if `maxwidth` param is too large
            if ($query['maxwidth'] && (int)$query['maxwidth'] > 658) {
                $query['maxwidth'] = 658;
            }

            $query['access_token'] = THREADS_API_TOKEN;

            return add_query_arg($query, $provider);
        }

        return $provider;
    }
}
