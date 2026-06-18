<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function assets_url($path = '')
{
    return base_url('assets/' . $path);
}
