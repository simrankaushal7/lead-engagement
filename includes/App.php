<?php
namespace LeadEngagement;

defined( 'ABSPATH' ) || exit;

class App {
	public function __construct() {
		new ACF();
		new EnqueueAssets();
	}

	public static function activate(): void {
		// Activation logic if needed.
	}

	public static function deactivate(): void {
		// Deactivation logic if needed.
	}
}