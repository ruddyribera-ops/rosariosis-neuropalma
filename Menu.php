<?php
/**
 * Generate Menu entries
 *
 * Depending on:
 * Activated modules
 * User profile & exceptions
 *
 * Save it in $_ROSARIO['Menu'] global var
 *
 * @package RosarioSIS
 */

if ( ! empty( $_ROSARIO['Menu'] ) )
{
	return;
}

if ( ! isset( $RosarioModules ) )
{
	global $RosarioModules;
}

// Include Menu.php for each active module.
foreach ( (array) $RosarioModules as $module => $active )
{
	if ( $active )
	{
		if ( ROSARIO_DEBUG )
		{
			include 'modules/' . $module . '/Menu.php';
		}
		else
			@include 'modules/' . $module . '/Menu.php';
	}
}

$profile = User( 'PROFILE' );

if ( $profile == 'student' )
{
	// Force student profile to parent (same rights in Menu.php files).
	$profile = 'parent';
}

$_ROSARIO['Menu'] = [];

// Loop menu entries for each module & profile.
// Save menu entries in $_ROSARIO['Menu'] global var.
foreach ( (array) $menu as $modcat => $profiles )
{
	// FJ bugfix remove modules with no programs.
	$no_programs_in_module = true;

	$programs = issetVal( $profiles[ $profile ], [] );

	foreach ( (array) $programs as $program => $title )
	{
		if ( $program === 'title' // Module title.
			|| $program === 'default' // Default program when opening module.
			|| is_numeric( $program ) ) // If program is numeric, it is a section.
		{
			$_ROSARIO['Menu'][ $modcat ][ $program ] = $title;

			continue;
		}

		// If program allowed, add it.
		// Note: programs are already filtered by $menu[$modcat][$profile].
		// AllowUse() checks profile_exceptions / staff_exceptions for explicit denials.
		// For non-admin profiles, trust the $menu structure (program defined for that profile = allowed).
		if ( ( $profile !== 'admin' || AllowUse( $program, true ) ) // Cache all.
			&& ( $profile !== 'admin'
				|| empty( $exceptions[ $modcat ][ $program ] )
				|| AllowEdit( $program, true ) ) ) // Cache all.
		{
			$_ROSARIO['Menu'][ $modcat ][ $program ] = $title;

			// Default to first allowed program if default not allowed.
			if ( $profile === 'admin' )
			{
				if ( ! isset( $_ROSARIO['Menu'][ $modcat ]['default'] )
					|| ! AllowUse( $_ROSARIO['Menu'][ $modcat ]['default'] ) )
				{
					$_ROSARIO['Menu'][ $modcat ]['default'] = $program;
				}
			}
			elseif ( ! isset( $_ROSARIO['Menu'][ $modcat ]['default'] ) )
			{
				$_ROSARIO['Menu'][ $modcat ]['default'] = $program;
			}

			$no_programs_in_module = false;
		}
	}

	if ( $no_programs_in_module )
	{
		unset( $_ROSARIO['Menu'][ $modcat ] );
	}
	// Compat with Modules < 2.9: no title entry for Menu.
	elseif ( ! isset( $_ROSARIO['Menu'][ $modcat ]['title'] ) )
	{
		$_ROSARIO['Menu'][ $modcat ]['title'] = _( str_replace( '_', ' ', $modcat ) );
	}
}