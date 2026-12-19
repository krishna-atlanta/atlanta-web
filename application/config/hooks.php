<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$hook['post_controller_constructor'] = array(
    array(
        'class'    => 'SecurityHeaders',
        'function' => 'set_security_headers',
        'filename' => 'SecurityHeaders.php',
        'filepath' => 'hooks',
    ),
    array(
        'class'    => '',
        'function' => 'cors',
        'filename' => 'cors.php',
        'filepath' => 'hooks',
    )
);


/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/user_guide/general/hooks.html
|
*/
