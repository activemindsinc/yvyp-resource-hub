<?php

namespace active-minds-2024\src\Collectors;

/**
 * Class DBCollector
 * @package ActiveMinds\Collectors
 *
 * Serves as a wrapper class to $wpdb to collect items from a DB table (generally non-WP tables)
 */

class DBCollector {

    protected $wpdb;
	protected $query;
	protected $results;

	protected $select_columns = [];
	protected $table;
	protected $where = "1=1";
    protected $page_number;
	protected $posts_per_page;
	protected $order_by = [];

	/**
	 * The constructor
	 */
	public function __construct() {
		$this->page_number = 1;
		$this->posts_per_page = 0;
        $this->wpdb = $GLOBALS['wpdb'];
	}

    /**
     * Updates the where part of the query. If using "IN" use whereIn() or whereNotIn()
     * @param string $key the key to filter against
     * @param string $value the value to match against the key
     * @param string $comparator the comparator tool to use for value
     *
     * @return DBCollector for chaining purposes
     */
	public function where($key, $value, $comparator = "=") {
	    if (is_array($value)) {
            if (strtoupper($comparator) === "IN") return $this->whereIn($key, $value);
            if (strtoupper($comparator) === "NOT IN") return $this->whereNotIn($key, $value);

            // @todo handle this error in a better approach
            return $this;
        }

	    list($key, $value, $comparator) = esc_sql([$key, $value, $comparator]);
        $this->where .= " AND {$key}{$comparator}{$value}";

        return $this;
    }

    /**
     * converts an array of primitives and strings into a SQL compatible portion for the query string
     * @param array[] $value the array to convert
     *
     * @return string a string like ("hello, world");
     */
    protected function buildInValue($values) {
        $sanitized_values = [];
        foreach ($values as $value) {
            if (is_int($value)) {
                $sanitized_values[] = $value;
            } else if (is_float($value)) {
                $sanitized_values[] = $value;
            } else if (is_bool($value)) {
                $sanitized_values[] = (int) $value;
            } else {
                $sanitized_values[] = '"' . esc_sql((string) $value) . '"';
            }
        }

        $value_str = implode(", ", $sanitized_values);
        $value_str = "({$value_str})";
        return $value_str;
    }

    /**
     * Updates the where part of the query using an array and IN
     * @param string $key the key to filter against
     * @param array $values the array values search IN
     *
     * @return DBCollector for chaining purposes
     */
    public function whereIn($key, $values) {
        $value = $this->buildInValue($values);

        $key = esc_sql($key);
        $this->where .= " AND {$key} IN {$value}";

        return $this;
    }

    /**
     * Updates the where part of the query using an array and NOT IN
     * @param string $key the key to filter against
     * @param array $values the array values search NOT IN
     *
     * @return DBCollector for chaining purposes
     */
    public function whereNotIn($key, $values) {
        $value = $this->buildInValue($values);

        $key = esc_sql($key);
        $this->where .= " AND {$key} NOT IN {$value}";

        return $this;
    }


    /**
     * Sets the table to select from
     * @param string $table the table name
     * @param bool $add_prefix (optional) add the WP table prefix automatically
     *
     * @return DBCollector for chaining purposes
     */
    public function table($table, $add_prefix = true) {
	    $table = esc_sql($table);
	    if ($add_prefix) $table = $this->wpdb->prefix . $table;
        $this->table = $table;

	    return $this;
    }

    /**
     * Adds a column (and alias) to select
     * @param string $column the column name
     * @param string $alias (optional) the alias to select as
     *
     * @return DBCollector for chaining purposes
     */
    public function column($column, $alias = null) {
	    $this->select_columns[] = [
	        "column" => esc_sql($column),
            "alias" => esc_sql($alias)
        ];

	    return $this;
    }

    /**
     * Builds the query for $wpdb->query
     * @return string the escaped SQL query
     */
	protected function buildQuery() {
	    $columns = $this->buildSelectColumns();
	    $table = $this->table;
	    $where = $this->where;
	    $order = $this->buildOrder();
	    $limit_offset = $this->buildLimitOffset();

	    $query = "SELECT {$columns} FROM {$table} WHERE {$where} {$order} {$limit_offset}";

	    return $query;
    }

    /**
     * Builds the order by statement
     * @return string the order by statement
     */
    protected function buildOrder() {
	    if (empty($this->order_by)) {
	        return "";
        }

	    $retval = "ORDER BY";
	    foreach ($this->order_by as $field => $order) {
	        $retval .= " {$field} {$order},";
        }

	    $retval = substr($retval, 0, -1);

	    return $retval;
    }

    /**
     * Builds the LIMIT ___ OFFSET ___ statement based on page number and posts per page
     * @return string the limt/offset string
     */
    protected function buildLimitOffset() {
        $limit_offset = "";

        // allow 0 or any negative number to not have a limit
        if ($this->posts_per_page >= 1) {
            $limit_offset .= "LIMIT {$this->posts_per_page}";
        }

	    // subtract 1 because if we're on page 1 we want to multiply by 0,
        // and if we're on page 2 or higher we want the offset to be the page number-1 times item per page
        // (ie: ppp = 10; page = 2; then we'd want to skip the first 10, not 20)
	    $page_number = $this->page_number - 1;
	    if ($page_number >= 1) {
            $offset = $this->posts_per_page * $page_number;
            $limit_offset .= " OFFSET {$offset}";
        }

	    return $limit_offset;
    }

    /**
     * Builds a comma-separated list of columns to select, defaults to * if none have been specified
     * @return string the list of columns
     */
    protected function buildSelectColumns() {
        $column_count = count($this->select_columns);
        if (!$column_count) return "*";

        $columns = "";
        for ($i = 0; $i < $column_count; $i++) {
            $columns .= $this->select_columns[$i]['column'];
            if ($this->select_columns[$i]['alias']) {
                $columns .= " as {$this->select_columns[$i]['alias']}";
            }

            if ($i < $column_count - 1) $columns .= ", ";
        }

        return $columns;
    }

	/**
	 * Runs the wpdb query
	 */
	protected function executeQuery($results_type) {
	    // whitelist WPDB get_results types
	    if (!in_array($results_type, ['OBJECT', 'OBJECT_K', 'ARRAY_A', 'ARRAY_N'])) {
	        $results_type = "OBJECT";
        }
		$this->query = $this->buildQuery();
		$this->results = $this->wpdb->get_results($this->query, $results_type);
	}


	/**
     * Runs the query and returns the results
     * @param string $results_type a results type compat with get_results() in $wpdb
	 * @return $results_type the results from wpdb
	 */
	public function get($results_type = "OBJECT") {
        $this->executeQuery($results_type);
		return $this->results;
	}


	/**
	 * Assigns the order of the query
	 * This can be called multiple times; however, the way
	 * WP handles this it is unclear which call will serve as primary,
	 * then secondary, tertiary, etc.
	 * @param string $field the field to order by
	 * @param string $direction ASC or DESC, default ASC
	 * @return DBCollector for chaining purposes
	 */
	public function order($field, $direction = "ASC") {
		$this->order_by[esc_sql($field)] = esc_sql($direction);
		return $this;
	}

	/**
	 * Alias for paged()
	 * @param int $page the page number to retrieve
	 * @return DBCollector for chaining purposes
	 */
	public function page($page) {
		$this->paged($page);
		return $this;
	}

	/**
	 * Sets the page number
	 * @param int $page the page number to retrieve
	 * @return DBCollector for chaining purposes
	 */
	public function paged($page) {
		$this->page_number = (int) $page;
		return $this;
	}

	/**
	 * Sets the posts per page for this query
	 * @param int $ppp the posts per page
	 * @return DBCollector for chaining purposes
	 */
	public function postsPerPage($ppp) {
		$this->posts_per_page = (int) $ppp;
		return $this;
	}

    /**
     * Alias for postPerPage()
     * @param int $ipp items per page
     * @return DBCollector for chaining purposes
     */
	public function itemsPerPage($ipp) {
	    return $this->postsPerPage($ipp);
    }

}