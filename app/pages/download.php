<?php
$user=require_role('student');$pdo=db();$sid=(int)$user['student_id'];$id=(int)($_GET['id']??0);
$q=$pdo->prepare('SELECT original_name,stored_name,mime_type,file_size FROM result_slips WHERE slip_id=? AND student_id=?');$q->execute([$id,$sid]);$file=$q->fetch();if(!$file)not_found();
$path=UPLOAD_DIR.'/'.$file['stored_name'];if(!is_file($path))not_found();
header('Content-Type: '.$file['mime_type']);header('Content-Length: '.filesize($path));header('Content-Disposition: inline; filename="'.str_replace(['"',"\r","\n"],'_',basename($file['original_name'])).'"');header('Cache-Control: private, no-store');readfile($path);exit;
