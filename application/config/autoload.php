<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| AUTO-LOADER
| -------------------------------------------------------------------
| This file specifies which systems should be loaded by default.
|
| Prototype:
|
|	$autoload['packages'] = array(APPPATH.'third_party', BASEPATH.'third_party');
|
|	$autoload['libraries'] = array('user_agent' => 'ua');
|
|	$autoload['drivers'] = array('cache');
|
|	$autoload['helper'] = array('url', 'file');
|	$autoload['config'] = array('config1', 'config2');
|
|	$autoload['language'] = array('lang1', 'lang2');
|
|	$autoload['model'] = array('first_model', 'second_model');
|
*/

$autoload['packages'] = array();

$autoload['libraries'] = array('database', 'session', 'ion_auth');

$autoload['drivers'] = array();

$autoload['helper'] = array('url', 'file', 'data_filter', 'form');

$autoload['config'] = array();

$autoload['language'] = array();

$autoload['model'] = array();


