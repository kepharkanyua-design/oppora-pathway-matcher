<?php
require_role('student');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('upload');
verify_csrf();
try {
    $resultId = create_eligibility_result(db(), student_id(), (int)($_POST['slip_id'] ?? 0), (int)($_POST['programme_id'] ?? 0));
    flash('success', 'Your eligibility report has been created.');
    go('result', ['id'=>$resultId]);
} catch (Throwable $ex) {
    flash('danger', $ex->getMessage());
    go('upload');
}
