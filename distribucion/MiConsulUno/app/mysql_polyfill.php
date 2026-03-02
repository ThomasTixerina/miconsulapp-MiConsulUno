<?php
/**
 * Simple Polyfill for mysql_* functions using mysqli.
 * This is meant strictly for legacy compatibility.
 */

if (!function_exists('mysql_connect')) {

    // Global connection link
    global $__mysql_polyfill_link;

    // Suppress warnings and notices for the legacy app running on PHP 8
    error_reporting(E_ERROR | E_PARSE);

    function mysql_connect($server = null, $username = null, $password = null, $new_link = false, $client_flags = 0) {
        if ($server === null) $server = ini_get("mysqli.default_host");
        if ($username === null) $username = ini_get("mysqli.default_user");
        if ($password === null) $password = ini_get("mysqli.default_pw");
        
        global $__mysql_polyfill_link;
        $__mysql_polyfill_link = mysqli_connect($server, $username, $password);
        if ($__mysql_polyfill_link) {
            mysqli_set_charset($__mysql_polyfill_link, "latin1");
        }
        return $__mysql_polyfill_link;
    }

    function mysql_select_db($database_name, $link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_select_db($link, $database_name);
    }

    function mysql_query($query, $link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_query($link, $query);
    }

    function mysql_fetch_assoc($result) {
        if (!($result instanceof mysqli_result)) return false;
        return mysqli_fetch_assoc($result);
    }

    function mysql_fetch_array($result, $result_type = MYSQLI_BOTH) {
        if (!($result instanceof mysqli_result)) return false;
        return mysqli_fetch_array($result, $result_type);
    }

    function mysql_fetch_row($result) {
        if (!($result instanceof mysqli_result)) return false;
        return mysqli_fetch_row($result);
    }

    function mysql_fetch_object($result, $class_name = "stdClass", $params = array()) {
        if (!($result instanceof mysqli_result)) return false;
        if (empty($params)) {
             return mysqli_fetch_object($result, $class_name);
        }
        return mysqli_fetch_object($result, $class_name, $params);
    }

    function mysql_num_rows($result) {
        if (!($result instanceof mysqli_result)) return false;
        return mysqli_num_rows($result);
    }

    function mysql_real_escape_string($unescaped_string, $link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_real_escape_string($link, $unescaped_string);
    }

    function mysql_error($link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_error($link);
    }

    function mysql_errno($link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_errno($link);
    }

    function mysql_insert_id($link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_insert_id($link);
    }

    function mysql_affected_rows($link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_affected_rows($link);
    }
    
    function mysql_free_result($result) {
        if (!($result instanceof mysqli_result)) return false;
        mysqli_free_result($result);
        return true;
    }

    function mysql_close($link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_close($link);
    }
    
    function mysql_get_server_info($link_identifier = null) {
        global $__mysql_polyfill_link;
        $link = $link_identifier !== null ? $link_identifier : $__mysql_polyfill_link;
        if (!$link) return false;
        return mysqli_get_server_info($link);
    }
    
    // Some older scripts use constants
    if(!defined('MYSQL_ASSOC')) define('MYSQL_ASSOC', MYSQLI_ASSOC);
    if(!defined('MYSQL_NUM')) define('MYSQL_NUM', MYSQLI_NUM);
    if(!defined('MYSQL_BOTH')) define('MYSQL_BOTH', MYSQLI_BOTH);
}
?>
