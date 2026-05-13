<?php
// Note: The 'active assignments' feature is not fully correct.  If a student has dropped and re-enrolled there can be multiple timespans for
// which the  assignemnts are 'active' for that student.  However, only the timespan of current enrollment is used for 'active' assignment
// determination.  It would be possible to include all enrollment timespans but only the current is used for simplicity.  This is not a bug
// but an accepted limitaion.

require_once 'ProgramFunctions/_makeLetterGrade.fnc.php';
require_once 'modules/Grades/includes/StudentAssignments.fnc.php';
require_once 'modules/Grades/includes/FinalGrades.inc.php';

if ( ! empty( $_REQUEST['period'] ) )
{
	// @since 10.9 Set current User Course Period before Secondary Teacher logic.
	SetUserCoursePeriod( $_REQUEST['period'] );
}

if ( ! empty( $_SESSION['is_secondary_teacher'] ) )
{
	// @since 6.9 Add Secondary Teacher: set User to main teacher.
	UserImpersonateTeacher();
}

$_REQUEST['include_inactive'] = issetVal( $_REQUEST['include_inactive'] );

$_REQUEST['include_all'] = issetVal( $_REQUEST['include_all'] );

$_REQUEST['type_id'] = issetVal( $_REQUEST['type_id'] );

$_REQUEST['assignment_id'] = issetVal( $_REQUEST['assignment_id'] );

// NeuroPalma Grades Performance Bands — classes already in stylesheet.css
echo '<script>
(function() {
  function npColorGrades() {
    document.querySelectorAll("table.list td, table.list td span").forEach(function(el) {
      var text = el.textContent || el.innerText;
      var val = parseFloat(text);
      if (!isNaN(val) && text.indexOf("%") !== -1 && text.indexOf("/") === -1) {
        el.className = "";
        if (val >= 90) el.className = "np-grade-excellent";
        else if (val >= 80) el.className = "np-grade-good";
        else if (val >= 70) el.className = "np-grade-average";
        else if (val >= 0) el.className = "np-grade-low";
      }
    });
  }
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", npColorGrades);
  } else {
    npColorGrades();
  }
})();
</script>';

DrawHeader( _( 'Gradebook' ) . ' - ' . ProgramTitle() . ' - ' . GetMP( UserMP() ) );