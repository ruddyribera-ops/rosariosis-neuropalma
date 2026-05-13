<?php
/**
 * Las Palmas Dashboard Cards
 * Injected after welcome message, before main dashboard
 */
if (User('PROFILE') === 'admin' || User('PROFILE') === 'teacher') {
    $total_students = DBGetOne("SELECT COUNT(*) FROM students");
    $total_teachers = DBGetOne("SELECT COUNT(*) FROM staff WHERE syear='" . UserSyear() . "' AND profile='teacher'");
    $total_cps = DBGetOne("SELECT COUNT(*) FROM course_periods WHERE syear='" . UserSyear() . "' AND school_id='" . UserSchool() . "'");
    $inic2 = DBGetOne("SELECT COUNT(*) FROM student_enrollment WHERE syear='" . UserSyear() . "' AND grade_id <= 26");
    $prim2 = DBGetOne("SELECT COUNT(*) FROM student_enrollment WHERE syear='" . UserSyear() . "' AND grade_id BETWEEN 27 AND 32");
    $sec2 = DBGetOne("SELECT COUNT(*) FROM student_enrollment WHERE syear='" . UserSyear() . "' AND grade_id >= 33");
    $today = DBDate();
    $att_today = DBGetOne("SELECT ROUND(AVG(CASE WHEN state_value = 2 THEN 100.0 ELSE 0.0 END), 0) FROM attendance_day WHERE school_date='" . $today . "' AND syear='" . UserSyear() . "'");
    if (is_null($att_today)) $att_today = 0;
?>
<br>
<div class="dashboard-card-grid" style="margin-bottom:10px;">
    <div class="dashboard-card">
        <div style="width:36px;height:36px;border-radius:8px;background:#E0F5E8;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:10px;">👩‍🎓</div>
        <div class="card-number"><?php echo $total_students; ?></div>
        <div class="card-label">Estudiantes · I:<?php echo $inic2; ?> P:<?php echo $prim2; ?> S:<?php echo $sec2; ?></div>
    </div>
    <div class="dashboard-card">
        <div style="width:36px;height:36px;border-radius:8px;background:#E3F0FF;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:10px;">👨‍🏫</div>
        <div class="card-number"><?php echo $total_teachers; ?></div>
        <div class="card-label">Docentes activos</div>
    </div>
    <div class="dashboard-card">
        <div style="width:36px;height:36px;border-radius:8px;background:#FFF3E0;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:10px;">📚</div>
        <div class="card-number"><?php echo $total_cps; ?></div>
        <div class="card-label">Períodos de clase</div>
    </div>
    <div class="dashboard-card">
        <div style="width:36px;height:36px;border-radius:8px;background:#F0E0FF;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:10px;">✅</div>
        <div class="card-number"><?php echo $att_today; ?>%</div>
        <div class="card-label">Asistencia hoy</div>
    </div>
</div>
<?php
}
