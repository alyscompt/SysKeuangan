<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Load the Ion_auth library first
require_once(APPPATH . 'libraries/Ion_auth.php');

/**
 * CI_Ion_auth wrapper class
 * This class extends Ion_auth to provide CI_ prefix compatibility
 * CodeIgniter looks for CI_ prefix when loading libraries
 */
class CI_Ion_auth extends Ion_auth
{
	// All methods are inherited from Ion_auth
	// This wrapper allows CodeIgniter to find the class with CI_ prefix
}
