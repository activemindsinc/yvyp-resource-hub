<?php

namespace active-minds-2024\src\Routers;

abstract class RestRouterBase {

	/**
	 * @var string the API namespace
	 */
	public static string $core_api_namespace = 'am';

	/**
	 * @var string the base to start the URL after namespace and version.
	 * Always include a trailing slash
	 */
	public static string $core_api_base = '/';

	/**
	 * @var int the API version. Do not include 'v'
	 */
	public static int $core_api_version = 1;

	/**
	 * Gets the namespace and version for the REST API Route. example "hl/v1"
	 * This serves as the first parameter for register_rest_route in WP >= 4.7
	 * @return string the namespace followed by '/v' and version number
	 *
	 */
	public static final function getAPINamespaceVersion(): string
    {
		return static::$core_api_namespace . "/v" . static::$core_api_version;
	}

	/**
	 * Gets the base for the route.
	 * @return string the base for the API Route
	 */
	public static final function getBase(): string
    {
		return static::$core_api_base;
	}

	/**
	 * Gets a common regular expression
	 * @param $type string the type of expression like ID or alphanumeric string (slug)
	 * @param $varname string the variable name
	 * @return string the regex string
	 */
	protected function getRegex(string $type, string $varname): string
    {
		$regex = '';

		switch ($type) {
			case "id":
			case "ID":
				$regex = "(?P<$varname>[\d]+)";
				break;

			case "slug":
				$regex = "(?P<$varname>[a-zA-Z0-9-]+)";
				break;
		}

		return $regex;
	}
}