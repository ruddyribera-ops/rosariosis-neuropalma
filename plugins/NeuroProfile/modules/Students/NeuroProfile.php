<?php
/**
 * NeuroProfile wrapper module for RosarioSIS 12.x
 *
 * Properly routes Students/NeuroProfile requests to the NeuroProfile plugin.
 * This wrapper is loaded via Modules.php (after Warehouse.php sets up the full stack)
 * and includes the plugin's NeuroProfile.php which has the actual UI.
 */

// Include the plugin's main module file
require_once 'plugins/NeuroProfile/modules/NeuroProfile/NeuroProfile.php';