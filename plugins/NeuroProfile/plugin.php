<?php
/**
 * NeuroProfile Plugin for RosarioSIS
 * Adds neuroinclusive student profiling, IEP goal tracking, and AI document generation.
 *
 * Requires: RosarioSIS 10.x+, PHP 8.0+, PostgreSQL
 */

define('_pluginName',        'NeuroProfile');
define('_pluginVersion',     '1.0.0');
define('_pluginURL',         'https://github.com/your-school/neurosis');
define('_pluginDescription', 'Neuroinclusive student profiles, IEP goal tracking, and AI-generated documents via NeuroSIS Bridge.');
define('_pluginIcon',        'fa-brain');

// Load functions
require_once __DIR__ . '/functions.php';
