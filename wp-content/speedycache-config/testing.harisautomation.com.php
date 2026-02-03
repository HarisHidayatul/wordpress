<?php

if(!defined('ABSPATH')){
	exit();
}

$speedycache_ac_config = array (
  'settings' => 
  array (
    'status' => false,
    'gzip' => true,
    'logged_in_user' => false,
    'mobile_theme' => false,
    'mobile' => false,
  ),
  'excludes' => 
  array (
    0 => 
    array (
      'type' => 'cookie',
      'prefix' => 'contain',
      'content' => 'cookieadmin',
    ),
    1 => 
    array (
      'type' => 'cookie',
      'prefix' => 'contain',
      'content' => 'consent',
    ),
    2 => 
    array (
      'type' => 'cookie',
      'prefix' => 'contain',
      'content' => 'cookie_admin',
    ),
    3 => 
    array (
      'type' => 'cookie',
      'prefix' => 'contain',
      'content' => 'cookieConsent',
    ),
  ),
);

if(empty($speedycache_ac_config) || !is_array($speedycache_ac_config)){
	$speedycache_ac_config = [];
}