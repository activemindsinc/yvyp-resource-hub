<?php

namespace active-minds-2024\src\Embeds;

class Instagram
{
    public static function init()
    {
        // Embed providers
        wp_oembed_add_provider(
            '#https?://(www\.)?instagr(\.am|am\.com)/(p|reel|reels)/.*#i',
            'https://graph.facebook.com/v24.0/instagram_oembed',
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
            str_ends_with($parsed_provider['path'], '/instagram_oembed') &&
            defined('META_API_TOKEN')
        ) {
            $_url = wp_parse_url($url);

            return add_query_arg([
                'access_token' => META_API_TOKEN,
                'url' => self::buildUrlString($_url),
            ], $provider);
        }

        return $provider;
    }

    /**
     * Constructs wierdly modified url string needed for instagram_oembed API calls.
     *
     */
    protected static function buildUrlString(array $parsed_url): string
    {
        $url_string = '';

        // Protocol needs to be omitted for some reason.

        if (isset($parsed_url['host']) && $parsed_url['host']) {
            $url_string .= $parsed_url['host'];
        }

        // Paths need to be prepended with `/instagram` for some reason.
        if (isset($parsed_url['path']) && $parsed_url['path']) {
            $url_string .= "/instagram{$parsed_url['path']}";
        }

        if (isset($parsed_url['query']) && $parsed_url['query']) {
            $url_string .= "?{$parsed_url['query']}";
        }

        if (isset($parsed_url['fragment']) && $parsed_url['fragment']) {
            $url_string .= "#{$parsed_url['fragment']}";
        }

        return $url_string;
    }
}
