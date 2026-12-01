<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../config.php';
$tables = [
 'departments'=>['pk'=>'department_id','fields'=>['department_name']],
 'students'=>['pk'=>'student_id','fields'=>['name','email','department_id']],
 'courses'=>['pk'=>'course_id','fields'=>['course_code','title','credits']],
 'enrollments'=>['pk'=>'enrollment_id','fields'=>['student_id','course_id','semester']]
];
function reply($data,$status=200){http_response_code($status);echo json_encode($data);exit;}
$table=$_GET['table']??'';
if (!isset($tables[$table])) reply(['error'=>'Invalid table'],400);
$pk=$tables[$table]['pk'];$fields=$tables[$table]['fields'];
$method=$_SERVER['REQUEST_METHOD'];
try {
 if ($method==='GET') {
  $stmt=$pdo->query("SELECT * FROM `$table` ORDER BY `$pk` DESC");
  reply($stmt->fetchAll());
 }
 $input=json_decode(file_get_contents('php://input'),true);
 if (!is_array($input)) reply(['error'=>'Invalid JSON body'],400);
 if ($method==='POST'||$method==='PUT') {
  $data=[];
  foreach($fields as $f){
   if(!array_key_exists($f,$input)||trim((string)$input[$f])==='') reply(['error'=>"$f is required"],400);
   $data[$f]=trim((string)$input[$f]);
  }
  if($table==='courses' && (!ctype_digit($data['credits']) || (int)$data['credits']<1 || (int)$data['credits']>6)) reply(['error'=>'Credits must be 1 to 6'],400);
  if($table==='students' && !filter_var($data['email'],FILTER_VALIDATE_EMAIL)) reply(['error'=>'Invalid email'],400);
  if($method==='POST'){
   $cols=implode(',',array_map(fn($f)=>"`$f`",$fields));
   $holders=implode(',',array_fill(0,count($fields),'?'));
   $stmt=$pdo->prepare("INSERT INTO `$table` ($cols) VALUES ($holders)");
   $stmt->execute(array_values($data));reply(['ok'=>true,'id'=>(int)$pdo->lastInsertId()],201);
  }
  $id=filter_var($input[$pk]??null,FILTER_VALIDATE_INT);
  if(!$id || $id<1) reply(['error'=>'Valid record ID required'],400);
  $assign=implode(',',array_map(fn($f)=>"`$f`=?",$fields));
  $stmt=$pdo->prepare("UPDATE `$table` SET $assign WHERE `$pk`=?");
  $stmt->execute([...array_values($data),$id]);reply(['ok'=>true]);
 }
 if($method==='DELETE'){
  $id=filter_var($input[$pk]??null,FILTER_VALIDATE_INT);
  if(!$id || $id<1) reply(['error'=>'Valid record ID required'],400);
  $stmt=$pdo->prepare("DELETE FROM `$table` WHERE `$pk`=?");$stmt->execute([$id]);
  reply(['ok'=>true]);
 }
 reply(['error'=>'Method not allowed'],405);
} catch(PDOException $e){
 $code=$e->getCode();
 $msg=($code==='23000')?'This record is duplicated or is referenced by another record.': 'Database operation failed.';
 reply(['error'=>$msg],409);
}
