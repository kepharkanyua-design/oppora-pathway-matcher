<?php
declare(strict_types=1);

function grade_rows(PDO $pdo): array
{
    return $pdo->query('SELECT grade_id, grade_code, points FROM grade_scale ORDER BY sort_order')->fetchAll();
}

function accepted_upload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Choose a result slip file before saving.');
    }
    if (($file['size'] ?? 0) > MAX_SLIP_BYTES) {
        throw new RuntimeException('The result slip is larger than 2 MB. Choose a smaller PDF, JPG or PNG file.');
    }
    $tmp = (string)($file['tmp_name'] ?? '');
    if (!is_uploaded_file($tmp)) throw new RuntimeException('The uploaded file could not be verified. Please upload it again.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    $allowed = ['application/pdf'=>'pdf', 'image/jpeg'=>'jpg', 'image/png'=>'png'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Only PDF, JPG or PNG files up to 2 MB are accepted.');
    return ['mime'=>$mime, 'extension'=>$allowed[$mime]];
}

function save_result_slip(PDO $pdo, int $studentId, array $file, int $meanGradeId, array $subjectIds, array $gradeIds): int
{
    $verified = accepted_upload($file);
    if ($meanGradeId < 1) throw new RuntimeException('Select the mean grade shown on your result slip.');
    if (count($subjectIds) < 1) throw new RuntimeException('Enter at least one subject and its grade.');
    if (count($subjectIds) !== count($gradeIds)) throw new RuntimeException('Every subject must have a grade.');

    $normalised = [];
    foreach ($subjectIds as $i => $rawSubject) {
        $sid = filter_var($rawSubject, FILTER_VALIDATE_INT);
        $gid = filter_var($gradeIds[$i] ?? null, FILTER_VALIDATE_INT);
        if (!$sid || !$gid) throw new RuntimeException('Choose a valid subject and grade in every row.');
        if (isset($normalised[$sid])) throw new RuntimeException('A subject can only appear once on a result slip.');
        $normalised[$sid] = $gid;
    }

    $gradeCheck = $pdo->prepare('SELECT COUNT(*) FROM grade_scale WHERE grade_id = ?');
    $subjectCheck = $pdo->prepare('SELECT COUNT(*) FROM subjects WHERE subject_id = ?');
    foreach ($normalised as $sid => $gid) {
        $gradeCheck->execute([$gid]);
        $subjectCheck->execute([$sid]);
        if (!$gradeCheck->fetchColumn() || !$subjectCheck->fetchColumn()) throw new RuntimeException('One of the selected subjects or grades is invalid.');
    }
    $gradeCheck->execute([$meanGradeId]);
    if (!$gradeCheck->fetchColumn()) throw new RuntimeException('The mean grade is invalid.');

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0750, true) && !is_dir(UPLOAD_DIR)) {
        throw new RuntimeException('Secure file storage could not be created.');
    }
    $stored = bin2hex(random_bytes(24)) . '.' . $verified['extension'];
    $destination = UPLOAD_DIR . '/' . $stored;
    if (!move_uploaded_file((string)$file['tmp_name'], $destination)) throw new RuntimeException('The result slip could not be saved. Please try again.');

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO result_slips (student_id, original_name, stored_name, mime_type, file_size, mean_grade_id) VALUES (?, ?, ?, ?, ?, ?)');
        $original = basename((string)($file['name'] ?? 'result-slip'));
        $stmt->execute([$studentId, mb_substr($original, 0, 180), $stored, $verified['mime'], (int)$file['size'], $meanGradeId]);
        $slipId = (int)$pdo->lastInsertId();
        $insert = $pdo->prepare('INSERT INTO subject_grades (slip_id, subject_id, grade_id) VALUES (?, ?, ?)');
        foreach ($normalised as $sid => $gid) $insert->execute([$slipId, $sid, $gid]);
        $pdo->commit();
        return $slipId;
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if (is_file($destination)) unlink($destination);
        throw $ex;
    }
}

function load_slip(PDO $pdo, int $studentId, int $slipId): array
{
    $stmt = $pdo->prepare('SELECT rs.*, gs.grade_code AS mean_grade FROM result_slips rs JOIN grade_scale gs ON gs.grade_id = rs.mean_grade_id WHERE rs.slip_id = ? AND rs.student_id = ?');
    $stmt->execute([$slipId, $studentId]);
    $slip = $stmt->fetch();
    if (!$slip) throw new RuntimeException('That result slip was not found in your account.');
    $grades = $pdo->prepare('SELECT sg.subject_id, s.name AS subject_name, sg.grade_id, gs.grade_code, gs.points FROM subject_grades sg JOIN subjects s ON s.subject_id = sg.subject_id JOIN grade_scale gs ON gs.grade_id = sg.grade_id WHERE sg.slip_id = ? ORDER BY s.name');
    $grades->execute([$slipId]);
    $slip['grades'] = $grades->fetchAll();
    return $slip;
}

function evaluate_programme(PDO $pdo, int $programmeId, array $slip): array
{
    $q = $pdo->prepare('SELECT pr.requirement_id, pr.requirement_type, pr.subject_id, pr.source_label, pr.source_url, pr.intake_year, s.name AS subject_name, gs.grade_code AS required_grade, gs.points AS required_points FROM programme_requirements pr JOIN grade_scale gs ON gs.grade_id = pr.minimum_grade_id LEFT JOIN subjects s ON s.subject_id = pr.subject_id WHERE pr.programme_id = ? ORDER BY pr.requirement_type, s.name');
    $q->execute([$programmeId]);
    $requirements = $q->fetchAll();
    $gradeBySubject = [];
    foreach ($slip['grades'] as $g) $gradeBySubject[(int)$g['subject_id']] = $g;
    $meanPoints = grade_points((string)$slip['mean_grade']);
    $details = [];
    $unmet = [];
    foreach ($requirements as $rule) {
        if ($rule['requirement_type'] === 'mean') {
            $obtained = $slip['mean_grade'];
            $obtainedPoints = $meanPoints;
            $label = 'KCSE mean grade';
        } else {
            $row = $gradeBySubject[(int)$rule['subject_id']] ?? null;
            $obtained = $row['grade_code'] ?? null;
            $obtainedPoints = $row ? (int)$row['points'] : null;
            $label = (string)$rule['subject_name'];
        }
        $met = $obtainedPoints !== null && $obtainedPoints >= (int)$rule['required_points'];
        $detail = [
            'requirement_id'=>(int)$rule['requirement_id'], 'requirement_type'=>$rule['requirement_type'],
            'subject_name'=>$label, 'required_grade'=>$rule['required_grade'],
            'obtained_grade'=>$obtained, 'met'=>$met,
            'source_label'=>$rule['source_label'] ?? null, 'source_url'=>$rule['source_url'] ?? null,
            'intake_year'=>$rule['intake_year'] ?? null,
            'reason'=>$met ? "$label: {$obtained} meets the minimum of {$rule['required_grade']}." : ($obtained === null ? "$label: no grade was entered; {$rule['required_grade']} is required." : "$label: {$obtained} is below the required {$rule['required_grade']}.")
        ];
        $details[] = $detail;
        if (!$met) $unmet[] = $detail;
    }
    return ['requirements'=>$requirements, 'details'=>$details, 'unmet'=>$unmet, 'eligible'=>count($requirements) > 0 && count($unmet) === 0];
}

function recommend_alternatives(PDO $pdo, int $studentId, int $slipId, int $resultId, int $excludedProgrammeId, array $slip): array
{
    $profile = ['subjects'=>[], 'interests'=>[], 'career_areas'=>[], 'work_types'=>[]];
    $queries = [
        'subjects' => ['SELECT s.name FROM profile_subjects ps JOIN subjects s ON s.subject_id = ps.subject_id WHERE ps.student_id = ? ORDER BY ps.priority, s.name', []],
        'interests' => ['SELECT interest FROM profile_interests WHERE student_id = ?', []],
        'career_areas' => ['SELECT career_area FROM profile_career_areas WHERE student_id = ?', []],
        'work_types' => ['SELECT work_type FROM profile_work_types WHERE student_id = ?', []],
    ];
    foreach ($queries as $key => [$sql]) {
        $stmt = $pdo->prepare($sql); $stmt->execute([$studentId]);
        $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $profile[$key] = array_map('strval', $rows);
    }
    $gradeBySubject = [];
    foreach ($slip['grades'] as $g) $gradeBySubject[(int)$g['subject_id']] = $g;

    $programmes = $pdo->prepare('SELECT p.programme_id, p.title, p.award, p.interests, p.career_areas, p.work_types, u.name AS institution FROM programmes p JOIN universities u ON u.university_id = p.university_id WHERE p.is_active = 1 AND p.programme_id <> ? ORDER BY p.title');
    $programmes->execute([$excludedProgrammeId]);
    $eligible = [];
    foreach ($programmes->fetchAll() as $p) {
        $evaluation = evaluate_programme($pdo, (int)$p['programme_id'], $slip);
        if (!$evaluation['eligible']) continue; // Interests never override mandatory rules.
        $ruleSubjects = array_values(array_filter(array_map(fn($r) => $r['subject_name'], $evaluation['requirements']), fn($n) => $n && $n !== 'KCSE mean grade'));
        $profileSubjectLower = array_map('mb_strtolower', $profile['subjects']);
        $subjectOverlap = $profileSubjectLower ? 100 * count(array_intersect(array_map('mb_strtolower', $ruleSubjects), $profileSubjectLower)) / count($profileSubjectLower) : 0;
        $gradeValues = [];
        foreach ($evaluation['requirements'] as $r) {
            if ($r['requirement_type'] === 'subject' && isset($gradeBySubject[(int)$r['subject_id']])) $gradeValues[] = (int)$gradeBySubject[(int)$r['subject_id']]['points'];
        }
        $strength = $gradeValues ? (array_sum($gradeValues) / count($gradeValues)) / 12 * 100 : 0;
        $subjectFit = $profile['subjects'] ? (0.65 * $subjectOverlap + 0.35 * $strength) : $strength;
        $interestFit = tag_match_score($profile['interests'], json_tags($p['interests']));
        $careerFit = tag_match_score($profile['career_areas'], json_tags($p['career_areas']));
        $workFit = tag_match_score($profile['work_types'], json_tags($p['work_types']));
        $score = round(0.55 * $subjectFit + 0.20 * $interestFit + 0.15 * $careerFit + 0.10 * $workFit, 1);
        $p['score'] = $score;
        $p['summary'] = 'Eligible on the saved entry rules; ranked by subject fit, interests, career areas and preferred type of work.';
        $eligible[] = $p;
    }
    usort($eligible, fn($a, $b) => $b['score'] <=> $a['score']);
    $insert = $pdo->prepare('INSERT INTO recommended_alternatives (result_id, programme_id, match_score, match_summary, rank_order) VALUES (?, ?, ?, ?, ?)');
    foreach ($eligible as $i => $p) $insert->execute([$resultId, $p['programme_id'], $p['score'], $p['summary'], $i + 1]);
    return $eligible;
}

function create_eligibility_result(PDO $pdo, int $studentId, int $slipId, int $programmeId): int
{
    $slip = load_slip($pdo, $studentId, $slipId);
    $p = $pdo->prepare('SELECT p.programme_id, p.title, u.name AS institution FROM programmes p JOIN universities u ON u.university_id = p.university_id WHERE p.programme_id = ? AND p.is_active = 1');
    $p->execute([$programmeId]);
    $programme = $p->fetch();
    if (!$programme) throw new RuntimeException('That programme is no longer available. Choose an active programme.');
    $evaluation = evaluate_programme($pdo, $programmeId, $slip);
    if (!$evaluation['requirements']) throw new RuntimeException('This programme has no entry requirements recorded yet. Please choose another programme or contact the administrator.');

    $status = $evaluation['eligible'] ? 'eligible' : 'not_eligible';
    $explanation = $evaluation['eligible']
        ? 'You meet all ' . count($evaluation['details']) . ' recorded mandatory entry requirement(s) for ' . $programme['title'] . '. Check the source and intake notes before applying.'
        : 'You do not currently meet ' . count($evaluation['unmet']) . ' of the ' . count($evaluation['details']) . ' recorded mandatory requirement(s) for ' . $programme['title'] . '. The unmet items are listed below. Eligible alternatives are ranked by your profile.';

    $pdo->beginTransaction();
    try {
        $snapshot = json_encode($evaluation['details'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $ins = $pdo->prepare('INSERT INTO eligibility_results (student_id, slip_id, programme_id, status, explanation, requirements_snapshot) VALUES (?, ?, ?, ?, ?, ?)');
        $ins->execute([$studentId, $slipId, $programmeId, $status, $explanation, $snapshot]);
        $resultId = (int)$pdo->lastInsertId();
        $unmetIns = $pdo->prepare('INSERT INTO unmet_requirements (result_id, requirement_type, subject_name, required_grade_code, obtained_grade_code, reason) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($evaluation['unmet'] as $u) $unmetIns->execute([$resultId, $u['requirement_type'], $u['subject_name'], $u['required_grade'], $u['obtained_grade'], $u['reason']]);
        if (!$evaluation['eligible']) recommend_alternatives($pdo, $studentId, $slipId, $resultId, $programmeId, $slip);
        $pdo->commit();
        return $resultId;
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}
