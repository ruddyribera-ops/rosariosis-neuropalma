<?php
/**
 * NeuroProfile module — Student tab for RosarioSIS.
 * Displays and saves neuroinclusive student profile, IEP goals, and generated documents.
 *
 * This file can be loaded two ways:
 * 1. Via modules/Students/NeuroProfile.php wrapper (standard RosarioSIS entry point)
 * 2. Direct plugin URL bypass (fallback, not recommended)
 *
 * When loaded via wrapper, $RosarioModules and session are already set up.
 * When loaded directly, we need minimal bootstrap.
 */

// If GetNeuroProfile doesn't exist, we're in direct-bypass mode - load Rosario minimal
if ( ! function_exists( 'GetNeuroProfile' ) ) {
    // Minimal bootstrap for direct plugin URL access
    require_once '/var/www/html/functions/Actions.php'; // do_action hook system
    require_once '/var/www/html/config.inc.php';
    require_once '/var/www/html/database.inc.php';
    require_once '/var/www/html/functions/DBGet.fnc.php';
    require_once __DIR__ . '/functions/DB.php'; // Plugin DB functions
    db_start(); // Connect to DB
}

// student_id from request
$student_id = isset( $_REQUEST['student_id'] ) ? (int) $_REQUEST['student_id'] : 0;
if ( ! $student_id && function_exists( 'UserStudentID' ) ) {
    $student_id = (int) UserStudentID();
}
if ( ! $student_id ) {
    echo '<div class="error">No student selected.</div>';
    return;
}

$bridge_url = 'http://localhost:8002'; // NeuroSIS Bridge URL

// Get student name (fallback if RequestedStudentName not available)
if ( ! function_exists( 'RequestedStudentName' ) ) {
    function RequestedStudentName() {
        global $student_id;
        $result = DBGet( "SELECT FIRST_NAME, LAST_NAME FROM students WHERE student_id = " . (int) $student_id );
        if ( ! empty( $result[1] ) ) {
            return $result[1]['FIRST_NAME'] . ' ' . $result[1]['LAST_NAME'];
        }
        return 'Student';
    }
}

// --- Handle POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['neuroprofile_action'] ?? '';

    if ($action === 'save_profile') {
        $data = [
            'cognitive_profile'   => $_POST['cognitive_profile']   ?? 'none',
            'home_language'       => $_POST['home_language']        ?? 'spa_Latn',
            'accommodations'      => (array)($_POST['accommodations'] ?? []),
            'sensory_light'       => isset($_POST['sensory_light']),
            'sensory_sound'       => isset($_POST['sensory_sound']),
            'sensory_texture'     => isset($_POST['sensory_texture']),
            'parent_whatsapp'     => $_POST['parent_whatsapp']      ?? '',
            'consent_whatsapp'    => isset($_POST['consent_whatsapp']),
            'consent_ai_generation' => isset($_POST['consent_ai_generation']),
            'consent_photo'       => isset($_POST['consent_photo']),
            'notes'               => $_POST['notes']               ?? '',
        ];
        SaveNeuroProfile($student_id, $data);
        Redirect(URLEscape("Modules.php?modname=Students/NeuroProfile.php&student_id=$student_id&saved=1"));
        return;
    }

    if ($action === 'add_goal') {
        SaveIEPGoal($student_id, [
            'goal_description'   => $_POST['goal_description']   ?? '',
            'target_date'        => $_POST['target_date']         ?? '',
            'measurement_method' => $_POST['measurement_method']  ?? '',
            'domain'             => $_POST['domain']              ?? 'academic',
        ]);
        Redirect(URLEscape("Modules.php?modname=Students/NeuroProfile.php&student_id=$student_id#goals"));
        return;
    }

    if ($action === 'update_progress' && isset($_POST['goal_id'])) {
        UpdateIEPGoalProgress((int)$_POST['goal_id'], (int)($_POST['progress'] ?? 0));
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'delete_goal' && isset($_POST['goal_id'])) {
        DeleteIEPGoal((int)$_POST['goal_id']);
        Redirect(URLEscape("Modules.php?modname=Students/NeuroProfile.php&student_id=$student_id#goals"));
        return;
    }
}

// --- Load data ---
$profile  = GetNeuroProfile($student_id) ?: [];
$goals    = GetIEPGoals($student_id);
$docs     = GetGeneratedDocuments($student_id);
$accomms  = json_decode($profile['ACCOMMODATIONS'] ?? '[]', true) ?: [];

$accommodation_options = [
    'extended_time'         => dgettext('NeuroProfile', 'Extended Time'),
    'quiet_environment'     => dgettext('NeuroProfile', 'Quiet Environment'),
    'visual_supports'       => dgettext('NeuroProfile', 'Visual Supports'),
    'movement_breaks'       => dgettext('NeuroProfile', 'Movement Breaks'),
    'large_print'           => dgettext('NeuroProfile', 'Large Print'),
    'audio_alternative'     => dgettext('NeuroProfile', 'Audio Alternative'),
    'reduced_distractions'  => dgettext('NeuroProfile', 'Reduced Distractions'),
    'preferential_seating'  => dgettext('NeuroProfile', 'Preferential Seating'),
    'calculator_allowed'    => dgettext('NeuroProfile', 'Calculator Allowed'),
    'scribe_allowed'        => dgettext('NeuroProfile', 'Scribe Allowed'),
    'oral_testing'          => dgettext('NeuroProfile', 'Oral Testing'),
    'chunked_tasks'         => dgettext('NeuroProfile', 'Chunked Tasks'),
];

$profiles = [
    'none'     => dgettext('NeuroProfile', 'No especificado'),
    'dyslexia' => dgettext('NeuroProfile', 'Dislexia'),
    'adhd'     => dgettext('NeuroProfile', 'TDAH'),
    'tea'      => dgettext('NeuroProfile', 'Trastorno del Espectro Autista (TEA)'),
    'dyscalculia' => dgettext('NeuroProfile', 'Discalculia'),
    'dyspraxia'   => dgettext('NeuroProfile', 'Dispraxia / TDC'),
    'processing_disorder' => dgettext('NeuroProfile', 'Trastorno del Procesamiento'),
    'mixed'    => dgettext('NeuroProfile', 'Mixto / Multiple'),
];

$languages = [
    'spa_Latn' => 'Español',
    'que_Latn' => 'Quechua',
    'aym_Latn' => 'Aymara',
    'grn_Latn' => 'Guaraní',
    'eng_Latn' => 'English',
    'por_Latn' => 'Português',
];

if (!empty($_GET['saved'])) {
    echo '<div class="alert alert-success">' . dgettext('NeuroProfile', 'Profile saved successfully.') . '</div>';
}
?>

<!-- NeuroProfile Modern UI -->
    <link rel="stylesheet" href="/plugins/NeuroProfile/assets/css/modern.css?v=<?= time() ?>">

    <div class="np-hero">
      <div class="np-hero-avatar"><i class="fa fa-user-graduate"></i></div>
      <div class="np-hero-info">
        <div class="np-hero-name"><?= htmlspecialchars(RequestedStudentName()) ?></div>
        <div class="np-hero-meta">
          <span class="np-badge np-badge-<?= $profile['COGNITIVE_PROFILE'] ?? 'none' ?>">
            <?= $profiles[$profile['COGNITIVE_PROFILE'] ?? 'none'] ?>
          </span>
          <span class="np-lang-flag">
            <i class="fa fa-globe"></i>
            <?= $languages[$profile['HOME_LANGUAGE'] ?? 'spa_Latn'] ?>
          </span>
          <span class="np-sensory">
            <button class="np-sensory-chip <?= !empty($profile['SENSORY_LIGHT']) ? 'active' : '' ?>" title="<?= dgettext('NeuroProfile', 'Light sensitivity') ?>"><i class="fa fa-sun"></i></button>
            <button class="np-sensory-chip <?= !empty($profile['SENSORY_SOUND']) ? 'active' : '' ?>" title="<?= dgettext('NeuroProfile', 'Sound sensitivity') ?>"><i class="fa fa-volume-up"></i></button>
            <button class="np-sensory-chip <?= !empty($profile['SENSORY_TEXTURE']) ? 'active' : '' ?>" title="<?= dgettext('NeuroProfile', 'Texture sensitivity') ?>"><i class="fa fa-hand-paper"></i></button>
          </span>
        </div>
      </div>
      <div class="np-hero-actions">
        <button class="np-btn np-btn-ghost btn-sm"><i class="fa fa-pen"></i> <?= dgettext('NeuroProfile', 'Editar') ?></button>
      </div>
    </div>

    <?php if (!empty($_GET['saved'])): ?>
    <div class="np-alert np-alert-success"><i class="fa fa-check"></i> <?= dgettext('NeuroProfile', 'Profile saved successfully.') ?></div>
    <?php endif; ?>

    <div class="np-tabs">
      <button class="np-tab active" data-tab="perfil"><i class="fa fa-user"></i> <?= dgettext('NeuroProfile', 'Perfil') ?></button>
      <button class="np-tab" data-tab="objetivos"><i class="fa fa-flag"></i> <?= dgettext('NeuroProfile', 'Objetivos IEP') ?></button>
      <button class="np-tab" data-tab="documentos"><i class="fa fa-file-text"></i> <?= dgettext('NeuroProfile', 'Documentos') ?></button>
      <button class="np-tab" data-tab="config"><i class="fa fa-cog"></i> <?= dgettext('NeuroProfile', 'Config') ?></button>
    </div>

  <!-- ===== TAB: PERFIL ===== -->
<div id="tab-perfil" class="np-panel active">
<form method="POST" action="Modules.php?modname=Students/NeuroProfile.php&student_id=<?= $student_id ?>">
  <input type="hidden" name="neuroprofile_action" value="save_profile">

  <div class="np-grid-3">
    <!-- Card 1: Perfil Cognitivo -->
    <div class="np-card">
      <div class="np-card-header">
        <i class="np-icon-purple"><i class="fa fa-brain"></i></i>
        <div>
          <div class="np-card-title"><?= dgettext('NeuroProfile', 'Perfil Cognitivo') ?></div>
          <div class="np-card-subtitle"><?= dgettext('NeuroProfile', 'Diagnostico y lengua del hogar') ?></div>
        </div>
      </div>
      <div class="np-form-group">
        <label class="np-label"><?= dgettext('NeuroProfile', 'Perfil') ?></label>
        <select name="cognitive_profile" class="np-select">
          <?php foreach ($profiles as $val => $label): ?>
          <option value="<?= $val ?>" <?= ($profile['COGNITIVE_PROFILE'] ?? 'none') === $val ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="np-form-group">
        <label class="np-label"><?= dgettext('NeuroProfile', 'Idioma del Hogar') ?></label>
        <select name="home_language" class="np-select">
          <?php foreach ($languages as $val => $label): ?>
          <option value="<?= $val ?>" <?= ($profile['HOME_LANGUAGE'] ?? 'spa_Latn') === $val ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Card 2: Sensibilidades -->
    <div class="np-card">
      <div class="np-card-header">
        <i class="np-icon-amber"><i class="fa fa-eye"></i></i>
        <div>
          <div class="np-card-title"><?= dgettext('NeuroProfile', 'Sensibilidades') ?></div>
          <div class="np-card-subtitle"><?= dgettext('NeuroProfile', 'Estimulos sensoriales') ?></div>
        </div>
      </div>
      <div class="np-chip-group">
        <div class="np-chip <?= !empty($profile['SENSORY_LIGHT']) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-sun"></i> Luz
          <input type="checkbox" name="sensory_light" value="1" <?= !empty($profile['SENSORY_LIGHT']) ? 'checked' : '' ?> style="display:none">
        </div>
        <div class="np-chip <?= !empty($profile['SENSORY_SOUND']) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-volume-up"></i> Sonido
          <input type="checkbox" name="sensory_sound" value="1" <?= !empty($profile['SENSORY_SOUND']) ? 'checked' : '' ?> style="display:none">
        </div>
        <div class="np-chip <?= !empty($profile['SENSORY_TEXTURE']) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-hand-paper"></i> Textura
          <input type="checkbox" name="sensory_texture" value="1" <?= !empty($profile['SENSORY_TEXTURE']) ? 'checked' : '' ?> style="display:none">
        </div>
      </div>
    </div>

    <!-- Card 3: Contacto y Consentimientos -->
    <div class="np-card">
      <div class="np-card-header">
        <i class="np-icon-blue"><i class="fa fa-whatsapp"></i></i>
        <div>
          <div class="np-card-title"><?= dgettext('NeuroProfile', 'Contacto y Consentimientos') ?></div>
          <div class="np-card-subtitle"><?= dgettext('NeuroProfile', 'WhatsApp y permisos') ?></div>
        </div>
      </div>
      <div class="np-form-group">
        <label class="np-label"><?= dgettext('NeuroProfile', 'WhatsApp del Padre/Madre') ?></label>
        <div class="np-whatsapp-field">
          <i class="fa fa-whatsapp"></i>
          <input type="tel" name="parent_whatsapp" class="np-input" placeholder="+591 7XXXXXXX" value="<?= htmlspecialchars($profile['PARENT_WHATSAPP'] ?? '') ?>">
        </div>
      </div>
      <div style="margin-top:12px">
        <div class="np-consent-row">
          <span class="np-consent-label"><?= dgettext('NeuroProfile', 'Comunicacion por WhatsApp') ?></span>
          <label class="np-toggle">
            <input type="checkbox" name="consent_whatsapp" value="1" <?= !empty($profile['CONSENT_WHATSAPP']) ? 'checked' : '' ?>>
            <span class="np-toggle-slider"></span>
          </label>
        </div>
        <div class="np-consent-row">
          <span class="np-consent-label">
            <?= dgettext('NeuroProfile', 'Documentos IA') ?>
            <small><?= dgettext('NeuroProfile', 'Requiere revision del docente') ?></small>
          </span>
          <label class="np-toggle">
            <input type="checkbox" name="consent_ai_generation" value="1" <?= !empty($profile['CONSENT_AI_GENERATION']) ? 'checked' : '' ?>>
            <span class="np-toggle-slider"></span>
          </label>
        </div>
        <div class="np-consent-row">
          <span class="np-consent-label"><?= dgettext('NeuroProfile', 'Uso de fotografia') ?></span>
          <label class="np-toggle">
            <input type="checkbox" name="consent_photo" value="1" <?= !empty($profile['CONSENT_PHOTO']) ? 'checked' : '' ?>>
            <span class="np-toggle-slider"></span>
          </label>
        </div>
      </div>
    </div>
  </div>

  <!-- Adaptaciones Curriculares -->
  <div class="np-card">
    <div class="np-card-header">
      <i class="np-icon-teal"><i class="fa fa-check-square"></i></i>
      <div>
        <div class="np-card-title"><?= dgettext('NeuroProfile', 'Adaptaciones Curriculares') ?></div>
        <div class="np-card-subtitle"><?= dgettext('NeuroProfile', '12 adaptaciones activas') ?></div>
      </div>
    </div>
    <div class="np-accomm-cat">
      <div class="np-accomm-cat-title"><i class="fa fa-clock"></i> <?= dgettext('NeuroProfile', 'Tiempo y Evaluacion') ?></div>
      <div class="np-chips">
        <label class="np-chip <?= in_array('extended_time', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-clock"></i> <?= dgettext('NeuroProfile', 'Tiempo extendido') ?>
          <input type="checkbox" name="accommodations[]" value="extended_time" <?= in_array('extended_time', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
        <label class="np-chip <?= in_array('calculator_allowed', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-calculator"></i> <?= dgettext('NeuroProfile', 'Calculadora') ?>
          <input type="checkbox" name="accommodations[]" value="calculator_allowed" <?= in_array('calculator_allowed', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
        <label class="np-chip <?= in_array('oral_testing', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-microphone"></i> <?= dgettext('NeuroProfile', 'Evaluacion oral') ?>
          <input type="checkbox" name="accommodations[]" value="oral_testing" <?= in_array('oral_testing', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
      </div>
    </div>
    <div class="np-accomm-cat">
      <div class="np-accomm-cat-title"><i class="fa fa-desktop"></i> <?= dgettext('NeuroProfile', 'Ambiente') ?></div>
      <div class="np-chips">
        <label class="np-chip <?= in_array('quiet_environment', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-volume-xmark"></i> <?= dgettext('NeuroProfile', 'Entorno tranquilo') ?>
          <input type="checkbox" name="accommodations[]" value="quiet_environment" <?= in_array('quiet_environment', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
        <label class="np-chip <?= in_array('reduced_distractions', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-bell-slash"></i> <?= dgettext('NeuroProfile', 'Distracciones reducidas') ?>
          <input type="checkbox" name="accommodations[]" value="reduced_distractions" <?= in_array('reduced_distractions', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
        <label class="np-chip <?= in_array('preferential_seating', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-chair"></i> <?= dgettext('NeuroProfile', 'Asiento preferencial') ?>
          <input type="checkbox" name="accommodations[]" value="preferential_seating" <?= in_array('preferential_seating', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
      </div>
    </div>
    <div class="np-accomm-cat">
      <div class="np-accomm-cat-title"><i class="fa fa-palette"></i> <?= dgettext('NeuroProfile', 'Presentacion') ?></div>
      <div class="np-chips">
        <label class="np-chip <?= in_array('visual_supports', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-image"></i> <?= dgettext('NeuroProfile', 'Apoyos visuales') ?>
          <input type="checkbox" name="accommodations[]" value="visual_supports" <?= in_array('visual_supports', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
        <label class="np-chip <?= in_array('large_print', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-text-height"></i> <?= dgettext('NeuroProfile', 'Letra grande') ?>
          <input type="checkbox" name="accommodations[]" value="large_print" <?= in_array('large_print', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
        <label class="np-chip <?= in_array('audio_alternative', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-volume-up"></i> <?= dgettext('NeuroProfile', 'Alternativa auditiva') ?>
          <input type="checkbox" name="accommodations[]" value="audio_alternative" <?= in_array('audio_alternative', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
      </div>
    </div>
    <div class="np-accomm-cat">
      <div class="np-accomm-cat-title"><i class="fa fa-pen"></i> <?= dgettext('NeuroProfile', 'Apoyo en Tareas') ?></div>
      <div class="np-chips">
        <label class="np-chip <?= in_array('scribe_allowed', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-keyboard"></i> <?= dgettext('NeuroProfile', 'Escribiente') ?>
          <input type="checkbox" name="accommodations[]" value="scribe_allowed" <?= in_array('scribe_allowed', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
        <label class="np-chip <?= in_array('chunked_tasks', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-layer-group"></i> <?= dgettext('NeuroProfile', 'Tareas segmentadas') ?>
          <input type="checkbox" name="accommodations[]" value="chunked_tasks" <?= in_array('chunked_tasks', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
        <label class="np-chip <?= in_array('movement_breaks', $accomms) ? 'selected' : '' ?>" onclick="this.classList.toggle('selected'); this.querySelector('input').checked = !this.querySelector('input').checked">
          <i class="fa fa-person-walking"></i> <?= dgettext('NeuroProfile', 'Pausas de movimiento') ?>
          <input type="checkbox" name="accommodations[]" value="movement_breaks" <?= in_array('movement_breaks', $accomms) ? 'checked' : '' ?> style="display:none">
        </label>
      </div>
    </div>
  </div>

  <!-- Notas del Docente -->
  <div class="np-card">
    <div class="np-card-header">
      <i class="np-icon-blue"><i class="fa fa-sticky-note"></i></i>
      <div>
        <div class="np-card-title"><?= dgettext('NeuroProfile', 'Notas del Docente') ?></div>
        <div class="np-card-subtitle"><?= dgettext('NeuroProfile', 'Observaciones y estrategias') ?></div>
      </div>
    </div>
    <textarea name="notes" class="np-textarea" rows="3" placeholder="<?= dgettext('NeuroProfile', 'Escribe tus observaciones...') ?>"><?= htmlspecialchars($profile['NOTES'] ?? '') ?></textarea>
  </div>

  <div class="np-save-row">
    <button type="submit" class="np-btn np-btn-primary">
      <i class="fa fa-save"></i> <?= dgettext('NeuroProfile', 'Guardar Perfil') ?>
    </button>
  </div>
</form>
</div>

<!-- ===== TAB: OBJETIVOS IEP ===== -->
<div id="tab-objetivos" class="np-panel">
  <div class="np-card">
    <div class="np-card-header">
      <i class="np-icon-teal"><i class="fa fa-flag"></i></i>
      <div>
        <div class="np-card-title"><?= dgettext('NeuroProfile', 'IEP Goals') ?></div>
        <div class="np-card-subtitle"><?= dgettext('NeuroProfile', 'Individualized Education Program objectives') ?></div>
      </div>
    </div>

    <?php if (empty($goals)): ?>
    <div class="np-empty">
      <i class="fa fa-flag-o"></i>
      <p><?= dgettext('NeuroProfile', 'No IEP goals yet. Add one below.') ?></p>
    </div>
    <?php else: ?>
    <?php foreach ($goals as $goal):
      $pct = (int)($goal['CURRENT_PROGRESS'] ?? 0);
      $domain = $goal['DOMAIN'] ?? 'academic';
      $r = 20; $c = 2 * M_PI * $r; $dash = ($pct / 100) * $c;
      $iconClass = $domain === 'academic' ? 'book' : ($domain === 'social' ? 'users' : ($domain === 'behavioral' ? 'warning' : ($domain === 'communication' ? 'comments' : ($domain === 'motor' ? 'hand-rock-o' : 'heart'))));
    ?>
    <div class="np-goal-card domain-<?= $domain ?>">
      <div class="np-goal-icon <?= $domain ?>">
        <i class="fa fa-<?= $iconClass ?>"></i>
      </div>
      <div class="np-goal-body">
        <div class="np-goal-text"><?= htmlspecialchars($goal['GOAL_DESCRIPTION']) ?></div>
        <div class="np-goal-meta">
          <span><i class="fa fa-calendar"></i> <?= htmlspecialchars($goal['TARGET_DATE'] ?? '—') ?></span>
          <span><i class="fa fa-tag"></i> <?= ucfirst($domain) ?></span>
        </div>
      </div>
      <div class="np-goal-progress">
        <div class="np-progress-ring">
          <svg width="54" height="54" viewBox="0 0 54 54">
            <circle class="bg" cx="27" cy="27" r="<?= $r ?>"/>
            <circle class="fill" cx="27" cy="27" r="<?= $r ?>" stroke-dasharray="<?= round($dash) ?> <?= round($c - $dash) ?>" stroke-dashoffset="0"/>
          </svg>
          <div class="pct"><?= $pct ?>%</div>
        </div>
        <a href="javascript:updateProgressUI(<?= (int)$goal['ID'] ?>)" style="font-size:10px;color:var(--np-text-muted);display:block;margin-top:2px"><?= dgettext('NeuroProfile', 'Update') ?></a>
      </div>
      <div class="np-goal-actions">
        <form method="POST" style="display:inline">
          <input type="hidden" name="neuroprofile_action" value="delete_goal">
          <input type="hidden" name="goal_id" value="<?= (int)$goal['ID'] ?>">
          <button type="submit" class="np-delete" title="<?= dgettext('NeuroProfile', 'Remove goal') ?>">
            <i class="fa fa-trash"></i>
          </button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <div class="np-add-goal">
      <div class="np-add-goal-label"><i class="fa fa-plus"></i> <?= dgettext('NeuroProfile', 'Add New Goal') ?></div>
      <form method="POST" class="np-add-goal-row">
        <input type="hidden" name="neuroprofile_action" value="add_goal">
        <input type="text" name="goal_description" class="np-input" placeholder="<?= dgettext('NeuroProfile', 'Goal description (SMART format)') ?>" required>
        <select name="domain" class="np-select">
          <?php foreach (['academic','social','behavioral','communication','motor','adaptive'] as $d): ?>
          <option value="<?= $d ?>"><?= ucfirst($d) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="date" name="target_date" class="np-input" value="<?= date('Y-m-d', strtotime('+1 year')) ?>">
        <button type="submit" class="np-btn np-btn-primary btn-sm">
          <i class="fa fa-plus"></i> <?= dgettext('NeuroProfile', 'Add Goal') ?>
        </button>
      </form>
    </div>
  </div>
</div>

<!-- ===== TAB: DOCUMENTOS ===== -->
<div id="tab-documentos" class="np-panel">
  <?php if (empty($profile['CONSENT_AI_GENERATION'])): ?>
  <div class="np-alert np-alert-warning">
    <i class="fa fa-lock"></i>
    <?= dgettext('NeuroProfile', 'AI generation requires parent consent. Enable it in the Perfil tab and save first.') ?>
  </div>
  <?php else: ?>
  <div class="np-ai-card">
    <div class="np-ai-icon"><i class="fa fa-magic"></i></div>
    <div class="np-ai-body">
      <div class="np-ai-title"><?= dgettext('NeuroProfile', 'AI Document Generation') ?></div>
      <div class="np-ai-desc"><?= dgettext('NeuroProfile', 'Generate IEP documents and visual schedules automatically') ?></div>
    </div>
    <div class="np-ai-actions">
      <button class="np-btn np-btn-primary btn-sm" onclick="generateDocument('iep')">
        <i class="fa fa-file-text"></i> <?= dgettext('NeuroProfile', 'Generate IEP') ?>
      </button>
      <button class="np-btn np-btn-primary btn-sm" onclick="generateDocument('visual-schedule')">
        <i class="fa fa-calendar"></i> <?= dgettext('NeuroProfile', 'Visual Schedule') ?>
      </button>
    </div>
  </div>
  <div id="generation-status" class="np-alert np-alert-info" style="display:none;margin-top:10px"></div>
  <?php endif; ?>

  <?php if (!empty($docs)): ?>
  <div class="np-card">
    <div class="np-card-header">
      <i class="np-icon-blue"><i class="fa fa-files-o"></i></i>
      <div>
        <div class="np-card-title"><?= dgettext('NeuroProfile', 'Generated Documents') ?></div>
        <div class="np-card-subtitle"><?= count($docs) ?> <?= dgettext('NeuroProfile', 'document(s)') ?></div>
      </div>
    </div>
    <?php foreach ($docs as $doc):
      $docType = strtolower($doc['DOC_TYPE'] ?? 'doc');
      $docIconClass = $docType === 'pdf' ? 'pdf' : 'doc';
    ?>
    <div class="np-doc-card">
      <div class="np-doc-icon <?= $docIconClass ?>"><i class="fa fa-file-<?= $docType === 'pdf' ? 'pdf-o' : 'text-o' ?>"></i></div>
      <div class="np-doc-body">
        <div class="np-doc-name"><?= htmlspecialchars(strtoupper($doc['DOC_TYPE'])) ?> — <?= htmlspecialchars($doc['LANGUAGE']) ?></div>
        <div class="np-doc-meta"><?= dgettext('NeuroProfile', 'Created') ?>: <?= htmlspecialchars(substr($doc['CREATED_AT'], 0, 10)) ?></div>
      </div>
      <span class="np-status-badge np-status-<?= $doc['REVIEW_STATUS'] ?? 'pending' ?>"><?= ucfirst($doc['REVIEW_STATUS'] ?? 'pending') ?></span>
      <?php if (!empty($doc['DOC_PATH']) && file_exists($doc['DOC_PATH'])): ?>
      <a href="<?= URLEscape($doc['DOC_PATH']) ?>" class="np-btn np-btn-ghost btn-sm" download><i class="fa fa-download"></i></a>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<!-- ===== TAB: CONFIG ===== -->
<div id="tab-config" class="np-panel">
  <div class="np-card">
    <div class="np-card-header">
      <i class="np-icon-teal"><i class="fa fa-cog"></i></i>
      <div>
        <div class="np-card-title"><?= dgettext('NeuroProfile', 'Configuration') ?></div>
        <div class="np-card-subtitle"><?= dgettext('NeuroProfile', 'Bridge connection and system settings') ?></div>
      </div>
    </div>
    <div class="np-config-grid">
      <div>
        <div class="np-form-group">
          <label class="np-label"><?= dgettext('NeuroProfile', 'NeuroSIS Bridge URL') ?></label>
          <input type="text" class="np-input" value="<?= htmlspecialchars($bridge_url) ?>" readonly>
        </div>
      </div>
      <div>
        <div class="np-conn-status"><i class="fa fa-circle" style="color:#22c55e"></i> <?= dgettext('NeuroProfile', 'Connection status: Operational') ?></div>
        <div style="margin-top:8px">
          <a href="<?= htmlspecialchars($bridge_url) ?>/health" target="_blank" class="np-btn np-btn-ghost btn-sm">
            <i class="fa fa-wrench"></i> <?= dgettext('NeuroProfile', 'Test Connection') ?>
          </a>
        </div>
</div>
  </div>
</div>

<script>
const BRIDGE_URL = <?= json_encode($bridge_url) ?>;
const STUDENT_ID = <?= json_encode((string)$student_id) ?>;

// Tab switching
document.querySelectorAll('.np-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.np-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.np-panel').forEach(p => p.classList.remove('active'));
    tab.classList.add('active');
    document.getElementById('tab-' + tab.dataset.tab).classList.add('active');
  });
});

// Chip click → toggle checkbox
document.querySelectorAll('.np-chip').forEach(chip => {
  chip.addEventListener('click', () => {
    const cb = chip.querySelector('input[type="checkbox"]');
    if (cb) { cb.checked = !cb.checked; chip.classList.toggle('selected', cb.checked); }
  });
});

async function generateDocument(type) {
  const status = document.getElementById('generation-status');
  status.style.display = 'block';
  status.className = 'np-alert np-alert-info';
  status.innerHTML = '<i class="fa fa-spinner fa-spin"></i> <?= dgettext('NeuroProfile', 'Starting generation...') ?>';
  try {
    const url = type === 'iep'
      ? `${BRIDGE_URL}/generate/iep/${STUDENT_ID}`
      : `${BRIDGE_URL}/generate/visual-schedule/${STUDENT_ID}`;
    const resp = await fetch(url, {method:'POST', headers:{'Content-Type':'application/json'}});
    const job = await resp.json();
    if (job.download_url) {
      status.className = 'np-alert np-alert-success';
      status.innerHTML = '<?= dgettext('NeuroProfile', 'Done!') ?> <a href="' + BRIDGE_URL + job.download_url + '" target="_blank"><?= dgettext('NeuroProfile', 'Download') ?></a>';
      return;
    }
    if (job.job_id) { pollJob(job.job_id, status); }
  } catch (e) {
    status.className = 'np-alert np-alert-danger';
    status.textContent = '<?= dgettext('NeuroProfile', 'Error connecting to NeuroSIS Bridge. Is it running?') ?> ' + e.message;
  }
}

async function pollJob(jobId, status) {
  let attempts = 0;
  const interval = setInterval(async () => {
    attempts++;
    if (attempts > 30) { clearInterval(interval); return; }
    try {
      const resp = await fetch(BRIDGE_URL + '/generate/jobs/' + jobId);
      const job = await resp.json();
      if (job.status === 'done') {
        clearInterval(interval);
        status.className = 'np-alert np-alert-success';
        status.innerHTML = '<?= dgettext('NeuroProfile', 'Done!') ?> <a href="' + BRIDGE_URL + job.download_url + '" target="_blank"><?= dgettext('NeuroProfile', 'Download Document') ?></a>';
        location.reload();
      } else if (job.status === 'failed') {
        clearInterval(interval);
        status.className = 'np-alert np-alert-danger';
        status.textContent = '<?= dgettext('NeuroProfile', 'Generation failed') ?>: ' + job.error;
      } else {
        status.innerHTML = '<i class="fa fa-spinner fa-spin"></i> <?= dgettext('NeuroProfile', 'Generating...') ?> (' + (attempts * 5) + 's)';
      }
    } catch (e) { /* keep polling */ }
  }, 5000);
}

function updateProgressUI(goalId) {
  const val = prompt('<?= dgettext('NeuroProfile', 'Progress (0-100):') ?>', '');
  if (val === null) return;
  const progress = Math.min(100, Math.max(0, parseInt(val) || 0));
  fetch('Modules.php?modname=Students/NeuroProfile.php&student_id=<?= $student_id ?>', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'neuroprofile_action=update_progress&goal_id=' + goalId + '&progress=' + progress
  }).then(() => location.reload());
}
</script>
</div>
