<?php
/**
 * NeuroProfile plugin hooks and initialization.
 */

require_once __DIR__ . '/modules/NeuroProfile/functions/DB.php';

// Register the NeuroProfile tab in the Students area
// @see plugin.php for module registration
// Note: AddProgramFunction not available in RosarioSIS 12.x - using direct URL access instead

// Initialize DB on plugin activation
if (!NeuroProfileTablesExist()) {
    NeuroProfileInitializeDatabase();
}

/**
 * Add NeuroProfile menu item under Students navigation.
 */
function NeuroProfileAddMenu(): void
{
    echo '<li><a href="index.php?modname=Students/NeuroProfile&student_id=' . UserStudentID() . '">'
        . '<i class="fa fa-brain fa-fw"></i> '
        . dgettext('NeuroProfile', 'Neurological Profile')
        . '</a></li>';
}
