<?php
$user=require_role('student');$pdo=db();$sid=(int)$user['student_id'];$pageTitle='Upload result slip';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 try{
  if((string)($_POST['confirm_grades']??'')!=='1'||(string)($_POST['grade_confirmation']??'')!=='1')throw new RuntimeException('Review your grades and confirm they match your result slip before saving.');
  $subjectIds=[];$gradeIds=[];$rawSubjects=$_POST['subject_id']??[];$rawGrades=$_POST['grade_id']??[];
  foreach($rawSubjects as $i=>$raw){$s=trim((string)$raw);$g=trim((string)($rawGrades[$i]??''));if($s===''&&$g==='')continue;if($s===''||$g==='')throw new RuntimeException('Complete both the subject and grade in each row you use.');$subjectIds[]=$s;$gradeIds[]=$g;}
  $slipId=save_result_slip($pdo,$sid,$_FILES['result_slip']??[],(int)($_POST['mean_grade_id']??0),$subjectIds,$gradeIds);
  $fav=(int)($_POST['preferred_programme_id']??0);if($fav){$c=$pdo->prepare('SELECT COUNT(*) FROM programmes WHERE programme_id=? AND is_active=1');$c->execute([$fav]);if($c->fetchColumn())$pdo->prepare('UPDATE students SET preferred_programme_id=? WHERE student_id=?')->execute([$fav,$sid]);}
  flash('success','Your result slip and subject grades have been saved. You can now check eligibility.');go('upload');
 }catch(Throwable $ex){$error=$ex->getMessage();}
}
$grades=grade_rows($pdo);$subjects=$pdo->query('SELECT subject_id,name FROM subjects WHERE is_active=1 ORDER BY name')->fetchAll();
$programmes=$pdo->query('SELECT p.programme_id,p.title,u.name AS institution FROM programmes p JOIN universities u ON u.university_id=p.university_id WHERE p.is_active=1 ORDER BY p.title')->fetchAll();
$favQ=$pdo->prepare('SELECT preferred_programme_id FROM students WHERE student_id=?');$favQ->execute([$sid]);$fav=(int)$favQ->fetchColumn();
$slips=$pdo->prepare('SELECT rs.slip_id,rs.original_name,rs.uploaded_on,gs.grade_code AS mean_grade,(SELECT COUNT(*) FROM subject_grades sg WHERE sg.slip_id=rs.slip_id) AS subject_count FROM result_slips rs JOIN grade_scale gs ON gs.grade_id=rs.mean_grade_id WHERE rs.student_id=? ORDER BY rs.uploaded_on DESC');$slips->execute([$sid]);$savedSlips=$slips->fetchAll();
require __DIR__.'/../partials/header.php';
?>
<div class="container app-shell page-wrap">
 <div class="mb-4"><div class="page-kicker">Academic record</div><h1 class="page-title">Upload your result slip</h1><p class="page-subtitle">Upload a clear copy of your KCSE result slip and enter the subject grades exactly as they appear. Oppora validates the file and grade entries before saving them.</p></div>
 <?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
 <div class="row g-4"><div class="col-lg-7"><form class="surface surface-pad" method="post" enctype="multipart/form-data" data-grade-review-form><?=csrf_field()?>
  <h2 class="section-title">1. Attach your result slip</h2><div class="mb-3 mt-3"><label class="form-label">Result slip file</label><input class="form-control" type="file" name="result_slip" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required><div class="form-text">PDF, JPG or PNG · Maximum file size 2 MB. Your file is stored privately.</div></div>
  <div class="mb-4"><label class="form-label">KCSE mean grade</label><select class="form-select" name="mean_grade_id" required><option value="">Select mean grade</option><?php foreach($grades as $g):?><option value="<?=$g['grade_id']?>" <?=((string)($_POST['mean_grade_id']??'')===(string)$g['grade_id'])?'selected':''?>><?=e($g['grade_code'])?></option><?php endforeach;?></select><div class="form-text">Enter the mean grade shown on your result slip; Oppora does not infer it from a partial list of subjects.</div></div>
  <div class="d-flex justify-content-between align-items-center gap-2 mb-2"><div><h2 class="section-title">2. Enter subject grades</h2><p class="muted-small mb-0">Add each subject once. Use the grades on your slip.</p></div><button class="btn btn-soft btn-sm" type="button" data-add-grade-row>+ Add subject</button></div>
  <div data-grade-rows><?php for($i=0;$i<3;$i++):?><div class="grade-input-row"><select class="form-select" name="subject_id[]"><option value="">Choose subject</option><?php foreach($subjects as $s):?><option value="<?=$s['subject_id']?>" <?=((string)($_POST['subject_id'][$i]??'')===(string)$s['subject_id'])?'selected':''?>><?=e($s['name'])?></option><?php endforeach;?></select><select class="form-select" name="grade_id[]"><option value="">Grade</option><?php foreach($grades as $g):?><option value="<?=$g['grade_id']?>" <?=((string)($_POST['grade_id'][$i]??'')===(string)$g['grade_id'])?'selected':''?>><?=e($g['grade_code'])?></option><?php endforeach;?></select><button class="icon-btn remove-grade-row" type="button" aria-label="Remove subject row" <?=$i===0?'hidden':''?>>×</button></div><?php endfor;?></div>
  <div class="source-note mt-3 mb-4">A result slip is evidence of your academic record. At this stage, grades are entered by you and validated against Oppora's grade scale; automatic text recognition (OCR) is not specified in the project documents.</div>
  <div class="mb-4"><label class="form-label">Programme to check (optional)</label><select class="form-select" name="preferred_programme_id"><option value="0">Keep my current preference</option><?php foreach($programmes as $p):?><option value="<?=$p['programme_id']?>" <?=((int)($_POST['preferred_programme_id']??$fav)===(int)$p['programme_id'])?'selected':''?>><?=e($p['title'].' — '.$p['institution'])?></option><?php endforeach;?></select></div>
  <button class="btn btn-primary w-100 py-3" type="submit" data-review-grades>Review grades before saving →</button>
  <section class="surface surface-pad mt-3" data-grade-review hidden aria-live="polite">
   <h2 class="section-title">Review your entries</h2>
   <p class="text-secondary small mt-2">Check these details against your result slip. Go back to edit anything before saving.</p>
   <dl class="small mb-3"><dt>Result slip</dt><dd data-review-file></dd><dt>KCSE mean grade</dt><dd data-review-mean></dd></dl>
   <h3 class="section-title">Subject grades</h3><ul class="small mb-3" data-review-subjects></ul>
   <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="grade_confirmation" value="1" id="grade_confirmation" data-grade-confirmation><label class="form-check-label small" for="grade_confirmation">I have checked these grades against my result slip.</label></div>
   <div class="d-flex gap-2"><button class="btn btn-soft" type="button" data-edit-grades>Edit grades</button><button class="btn btn-primary" type="submit" name="confirm_grades" value="1" data-confirm-grade-save>Confirm and save</button></div>
  </section>
  <noscript><div class="surface surface-pad mt-3"><p class="small">Review the file and grades above before confirming.</p><div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="grade_confirmation" value="1" id="grade_confirmation_noscript" required><label class="form-check-label small" for="grade_confirmation_noscript">I have checked these grades against my result slip.</label></div><button class="btn btn-primary w-100" type="submit" name="confirm_grades" value="1">Confirm and save</button></div></noscript>
 </form></div>
 <div class="col-lg-5"><div class="surface surface-pad"><h2 class="section-title">Your saved result slips</h2><p class="muted-small">Each check uses a saved version of your grades.</p>
  <?php if($savedSlips):?><div class="mt-3"><?php foreach($savedSlips as $slip):?><div class="rule-row mb-2"><div class="d-flex justify-content-between align-items-center gap-2"><div class="fw-bold small"><?=e($slip['original_name'])?></div><span class="badge-soft badge-neutral"><?=e($slip['mean_grade'])?></span></div><div class="muted-small mt-1"><?= (int)$slip['subject_count']?> subjects · <?=e(format_date($slip['uploaded_on']))?></div><div class="d-flex gap-2 mt-3"><a class="btn btn-soft btn-sm" href="?page=download&id=<?=$slip['slip_id']?>">View file</a><?php if($fav):?><form method="post" action="?page=check" class="m-0"><?=csrf_field()?><input type="hidden" name="slip_id" value="<?=$slip['slip_id']?>"><input type="hidden" name="programme_id" value="<?=$fav?>"><button class="btn btn-primary btn-sm">Check favourite programme</button></form><?php else:?><a class="btn btn-outline-primary btn-sm" href="?page=profile">Choose programme</a><?php endif;?></div></div><?php endforeach;?></div><?php else:?><div class="empty-state py-4"><div class="empty-icon">↑</div><div class="fw-bold text-dark">No result slips saved yet</div><p class="small mb-0">Your first saved slip will appear here.</p></div><?php endif;?>
 </div></div></div>
</div>
<?php require __DIR__.'/../partials/footer.php';?>
