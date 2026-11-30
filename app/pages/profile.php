<?php
$user=require_role('student');$pdo=db();$sid=(int)$user['student_id'];$pageTitle='My profile';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 try{
  $name=trim((string)($_POST['full_name']??''));$fav=(int)($_POST['preferred_programme_id']??0);
  if(mb_strlen($name)<2)throw new RuntimeException('Enter your full name.');
  if($fav){$chk=$pdo->prepare('SELECT COUNT(*) FROM programmes WHERE programme_id=? AND is_active=1');$chk->execute([$fav]);if(!$chk->fetchColumn())throw new RuntimeException('Choose an active programme.');}
  $subjects=array_values(array_unique(array_filter(array_map('intval',$_POST['subjects']??[]))));
  $interests=csv_tags((string)($_POST['interests']??''));$career=csv_tags((string)($_POST['career_areas']??''));$work=csv_tags((string)($_POST['work_types']??''));
  $pdo->beginTransaction();
  $pdo->prepare('UPDATE students SET full_name=?, preferred_programme_id=? WHERE student_id=?')->execute([$name,$fav?:null,$sid]);
  foreach(['profile_subjects'=>'subject_id','profile_interests'=>'interest','profile_career_areas'=>'career_area','profile_work_types'=>'work_type'] as $table=>$column)$pdo->prepare("DELETE FROM {$table} WHERE student_id=?")->execute([$sid]);
  $ins=$pdo->prepare('INSERT INTO profile_subjects(student_id,subject_id,priority) VALUES(?,?,?)');foreach($subjects as $i=>$subjectId)$ins->execute([$sid,$subjectId,$i+1]);
  foreach([['profile_interests','interest',$interests],['profile_career_areas','career_area',$career],['profile_work_types','work_type',$work]] as [$table,$column,$values]){$ins=$pdo->prepare("INSERT INTO {$table}(student_id,{$column}) VALUES(?,?)");foreach($values as $value)$ins->execute([$sid,$value]);}
  $pdo->commit();$_SESSION['user']['full_name']=$name;flash('success','Your profile has been saved.');go('profile');
 }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();$error=$ex->getMessage();}
}
$studentQ=$pdo->prepare('SELECT * FROM students WHERE student_id=?');$studentQ->execute([$sid]);$student=$studentQ->fetch();
$allSubjects=$pdo->query('SELECT subject_id,name FROM subjects WHERE is_active=1 ORDER BY name')->fetchAll();
$allProgrammes=$pdo->query('SELECT p.programme_id,p.title,u.name AS institution FROM programmes p JOIN universities u ON u.university_id=p.university_id WHERE p.is_active=1 ORDER BY p.title')->fetchAll();
$selectedQ=$pdo->prepare('SELECT subject_id FROM profile_subjects WHERE student_id=? ORDER BY priority');$selectedQ->execute([$sid]);$selectedSubjects=array_map('intval',$selectedQ->fetchAll(PDO::FETCH_COLUMN));
$tagValues=[];foreach(['profile_interests'=>'interest','profile_career_areas'=>'career_area','profile_work_types'=>'work_type'] as $table=>$col){$q=$pdo->prepare("SELECT {$col} FROM {$table} WHERE student_id=? ORDER BY {$col}");$q->execute([$sid]);$tagValues[$col]=implode(', ',$q->fetchAll(PDO::FETCH_COLUMN));}
require __DIR__.'/../partials/header.php';
?>
<div class="container app-shell page-wrap">
 <div class="mb-4"><div class="page-kicker">Student details</div><h1 class="page-title">Your profile</h1><p class="page-subtitle">Tell Oppora what interests you. Your profile helps rank eligible alternative programmes; it never overrides a programme's mandatory entry requirements.</p></div>
 <?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
 <form method="post" class="row g-4"><?=csrf_field()?>
  <div class="col-lg-7"><div class="surface surface-pad mb-4"><h2 class="section-title">Personal and programme details</h2><p class="muted-small mb-4">Keep your name and preferred programme up to date.</p>
   <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="full_name" required maxlength="140" value="<?=e($_POST['full_name']??$student['full_name'])?>"></div>
   <div class="mb-1"><label class="form-label">Preferred programme</label><select class="form-select" name="preferred_programme_id"><option value="0">Choose a programme</option><?php foreach($allProgrammes as $p):?><option value="<?=$p['programme_id']?>" <?=((int)($_POST['preferred_programme_id']??$student['preferred_programme_id'])===(int)$p['programme_id'])?'selected':''?>><?=e($p['title'].' — '.$p['institution'])?></option><?php endforeach;?></select><div class="form-text">You can change this choice before each eligibility check.</div></div>
  </div>
  <div class="surface surface-pad"><h2 class="section-title">Your favourite subjects</h2><p class="muted-small mb-3">Choose the subjects you enjoy or feel strongest in.</p><div class="check-grid"><?php foreach($allSubjects as $s):?><label class="check-option"><input type="checkbox" name="subjects[]" value="<?=$s['subject_id']?>" <?=in_array((int)$s['subject_id'],$selectedSubjects,true)?'checked':''?>> <?=e($s['name'])?></label><?php endforeach;?></div></div></div>
  <div class="col-lg-5"><div class="surface surface-pad mb-4"><h2 class="section-title">Interests and career areas</h2><p class="muted-small mb-3">Separate entries with commas. Use words that genuinely describe what you enjoy.</p>
   <div class="mb-3"><label class="form-label">Interests</label><textarea class="form-control" rows="3" name="interests" placeholder="e.g. technology, problem solving, helping others"><?=e($_POST['interests']??$tagValues['interest'])?></textarea></div>
   <div class="mb-3"><label class="form-label">Career areas</label><textarea class="form-control" rows="3" name="career_areas" placeholder="e.g. business, engineering, education"><?=e($_POST['career_areas']??$tagValues['career_area'])?></textarea></div>
   <div class="mb-1"><label class="form-label">Preferred type of work</label><textarea class="form-control" rows="3" name="work_types" placeholder="e.g. analytical, creative, people-focused"><?=e($_POST['work_types']??$tagValues['work_type'])?></textarea></div>
  </div><div class="source-note mb-3">Your stated preferences are used to sort alternatives only after Oppora confirms that you meet each alternative programme's recorded entry rules.</div><button class="btn btn-primary w-100 py-3" type="submit">Save my profile <span class="ms-1">→</span></button></div>
 </form>
</div>
<?php require __DIR__.'/../partials/footer.php';?>
