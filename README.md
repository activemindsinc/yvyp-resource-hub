# Your Voice Is Your Power Resource Hub - Open Sourced by Active Minds

> **⚠️ Reference material only.** This is an *excerpt* of a larger private theme, not a complete or installable WordPress theme. It **cannot** be dropped into WordPress and run as-is — some code intentionally references components, post types, and taxonomies that live in the full Active Minds theme and are not included here. Use it as a starting point/example for your own theme, not as a drop-in package.

In partnership with Google.org, this contains the relevant source code for the [Your Voice is Your Power Resource Hub](https://activeminds.org/resources/yvyp/?utm_source=github_repo&utm_medium=referral&utm_campaign=yvyp) that has been open sourced by Active Minds. A resource hub for young leaders passionate about creating change and supporting mental health in their communities.

You will need to define the below constants for this to meet dependencies. We recommend adding this snippet to wp-config.php.

```php 
if(!defined( "WP_ENVIRONMENT_TYPE" )) {
    define( 'WP_ENVIRONMENT_TYPE', 'live' );
}
if ( ! defined( 'WP_DEBUG' ) ) {
    define('WP_DEBUG', false);
    define('WP_DEBUG_DISPLAY', false);
    define('WP_DEBUG_LOG', false);
}
define ("ALGOLIA_INDEX_NAME_PREFIX", "wp_");
```

## Notes for adopters

Because this is an excerpt, a few things are specific to Active Minds' site and will need adapting:

- **YVYP hub term ID.** Resource-hub routing keys off a taxonomy term ID of `13`, which is what identifies the "YVYP" hub on Active Minds' site (see `ResourceTemplateRouter::YVYP_TERM_ID`, `src/Theme.php`, and the WordPress template file `taxonomy-resource-hub-13.php`). On your own site this term ID will differ — update the constant and rename the template file accordingly.
- **Third-party embed tokens (optional).** The Instagram/Facebook and Threads oEmbed helpers read `META_API_TOKEN` and `THREADS_API_TOKEN` from constants (define them in `wp-config.php` if you use those embeds). No tokens are stored in this repo.
- **Search.** The Algolia integration assumes the "WP Search with Algolia" plugin, which supplies the application ID and search keys at runtime — no keys are stored here.
