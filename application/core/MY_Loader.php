<?php (defined('BASEPATH')) OR exit('No direct script access allowed');

/* load the MX_Loader class */
require APPPATH."third_party/MX/Loader.php";

class MY_Loader extends MX_Loader {

	public function __call($method, $args)
	{
		$controller = isset($this->controller) ? $this->controller : CI::$APP;
		if (method_exists($controller, $method)) {
			return call_user_func_array(array($controller, $method), $args);
		}
		trigger_error('Call to undefined method ' . get_class($this) . '::' . $method . '()', E_USER_ERROR);
	}
}