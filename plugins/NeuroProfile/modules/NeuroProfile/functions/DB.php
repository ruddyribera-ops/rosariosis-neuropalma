<?php
/**
 * NeuroProfile data access functions.
 */

function NeuroProfileTablesExist(): bool
{
    $result = DBGet(
        "SELECT to_regclass('public.neuroprofile') AS tbl"
    );
    return !empty($result[1]['TBL']);
}

function NeuroProfileInitializeDatabase(): bool
{
    $sql_file = __DIR__ . '/../../../sql/neuroprofile_create.sql';
    if (!file_exists($sql_file)) {
        return false;
    }
    $sql = file_get_contents($sql_file);
    DBQuery($sql);
    return true;
}

function GetNeuroProfile(int $student_id): array|false
{
    $result = DBGet(
        "SELECT * FROM neuroprofile WHERE student_id = " . (int)$student_id
    );
    return $result[1] ?? false;
}

function SaveNeuroProfile(int $student_id, array $data): bool
{
    $existing = GetNeuroProfile($student_id);
    $profile_val   = DBEscapeString($data['cognitive_profile'] ?? 'none');
    $language_val  = DBEscapeString($data['home_language'] ?? 'spa_Latn');
    $accomm_val    = DBEscapeString(json_encode($data['accommodations'] ?? []));
    $modalities    = DBEscapeString(json_encode($data['preferred_modalities'] ?? []));
    $whatsapp_val  = DBEscapeString($data['parent_whatsapp'] ?? '');
    $notes_val     = DBEscapeString($data['notes'] ?? '');
    $light   = (int)!empty($data['sensory_light']);
    $sound   = (int)!empty($data['sensory_sound']);
    $texture = (int)!empty($data['sensory_texture']);
    $c_wa    = (int)!empty($data['consent_whatsapp']);
    $c_ai    = (int)!empty($data['consent_ai_generation']);
    $c_photo = (int)!empty($data['consent_photo']);

    if ($existing) {
        DBQuery("UPDATE neuroprofile SET
            cognitive_profile = '$profile_val',
            home_language = '$language_val',
            accommodations = '$accomm_val',
            preferred_modalities = '$modalities',
            sensory_light = $light,
            sensory_sound = $sound,
            sensory_texture = $texture,
            parent_whatsapp = '$whatsapp_val',
            consent_whatsapp = $c_wa,
            consent_ai_generation = $c_ai,
            consent_photo = $c_photo,
            notes = '$notes_val',
            updated_at = NOW()
            WHERE student_id = $student_id"
        );
    } else {
        DBQuery("INSERT INTO neuroprofile
            (student_id, cognitive_profile, home_language, accommodations,
             preferred_modalities, sensory_light, sensory_sound, sensory_texture,
             parent_whatsapp, consent_whatsapp, consent_ai_generation, consent_photo, notes)
            VALUES ($student_id, '$profile_val', '$language_val', '$accomm_val',
             '$modalities', $light, $sound, $texture,
             '$whatsapp_val', $c_wa, $c_ai, $c_photo, '$notes_val')"
        );
    }
    return true;
}

function GetIEPGoals(int $student_id): array
{
    return DBGet(
        "SELECT * FROM neuroprofile_iep_goals
         WHERE student_id = $student_id AND status = 'active'
         ORDER BY created_at ASC"
    ) ?: [];
}

function SaveIEPGoal(int $student_id, array $goal): int
{
    $desc    = DBEscapeString($goal['goal_description'] ?? '');
    $date    = !empty($goal['target_date']) ? "'" . DBEscapeString($goal['target_date']) . "'" : 'NULL';
    $method  = DBEscapeString($goal['measurement_method'] ?? '');
    $domain  = DBEscapeString($goal['domain'] ?? 'academic');
    $created_by = (int)(UserStaffID() ?: 0);

    DBQuery("INSERT INTO neuroprofile_iep_goals
        (student_id, goal_description, target_date, measurement_method, domain, created_by)
        VALUES ($student_id, '$desc', $date, '$method', '$domain', $created_by)"
    );
    return (int)DBLastInsertID();
}

function UpdateIEPGoalProgress(int $goal_id, int $progress): bool
{
    DBQuery("UPDATE neuroprofile_iep_goals
        SET current_progress = $progress, updated_at = NOW()
        WHERE id = $goal_id");
    return true;
}

function DeleteIEPGoal(int $goal_id): bool
{
    DBQuery("UPDATE neuroprofile_iep_goals SET status = 'discontinued' WHERE id = $goal_id");
    return true;
}

function GetGeneratedDocuments(int $student_id): array
{
    return DBGet(
        "SELECT * FROM neuroprofile_documents
         WHERE student_id = $student_id
         ORDER BY created_at DESC LIMIT 20"
    ) ?: [];
}

function LogGeneratedDocument(int $student_id, string $type, string $path, string $language): bool
{
    $type_val   = DBEscapeString($type);
    $path_val   = DBEscapeString($path);
    $lang_val   = DBEscapeString($language);
    $created_by = (int)(UserStaffID() ?: 0);
    DBQuery("INSERT INTO neuroprofile_documents (student_id, doc_type, doc_path, generated_by, language)
        VALUES ($student_id, '$type_val', '$path_val', $created_by, '$lang_val')"
    );
    return true;
}
