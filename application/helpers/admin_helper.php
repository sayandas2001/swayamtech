<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('admin_url')) {
    function admin_url($uri = '')
    {
        return base_url('admin/' . $uri);
    }
}
