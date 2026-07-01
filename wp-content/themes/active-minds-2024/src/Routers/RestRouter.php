<?php

namespace ActiveMinds\Routers;



use active/**
 * Class RESTRouter
 *
 * @package ActiveMinds
 *
 * Register WP REST API Routes
 */

class RestRouter extends RestRouterBase {

	/**
	 * Initializes the AJAX actions
	 */
	public function __construct()
    {
		add_action('rest_api_init', [$this, 'registerRoutes']);

	}

	/**
	 * Registers RESTful API routes for this feature
	 */
	public function registerRoutes(): void
    {
        $am_route = static::getAPINamespaceVersion();
        $feature_base = static::getBase();

        // swap out for quiz rest controller
//        $controller = new JobsRestController();
//        register_rest_route( $am_route, "jobs/search", [
//            [
//                'methods'       => 'GET',
//                'callback'      => [$controller, 'getHtml'],
//                'permission_callback' => '__return_true',
//            ]
//        ]);
    }
}