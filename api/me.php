<?php
require __DIR__.'/bootstrap.php'; $u=require_user();
if($u['role']==='patient'){$q=$pdo->prepare("SELECT a.id,a.specialty,a.appointment_date,a.note,a.status,u.name AS doctor_name FROM appointments a LEFT JOIN users u ON u.id=a.doctor_id WHERE a.patient_id=? ORDER BY a.appointment_date DESC");$q->execute([$u['id']]);}
elseif($u['role']==='doctor'){$q=$pdo->prepare("SELECT a.id,a.specialty,a.appointment_date,a.note,a.status,p.name AS patient_name FROM appointments a JOIN users p ON p.id=a.patient_id WHERE a.doctor_id=? ORDER BY a.appointment_date DESC");$q->execute([$u['id']]);}
else {$q=$pdo->query("SELECT a.id,a.specialty,a.appointment_date,a.status,p.name AS patient_name,d.name AS doctor_name FROM appointments a JOIN users p ON p.id=a.patient_id LEFT JOIN users d ON d.id=a.doctor_id ORDER BY a.created_at DESC LIMIT 100");}
$appointments=$q->fetchAll();
$stats=['appointments'=>count($appointments)];
if($u['role']==='admin'){$stats['users']=(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();$stats['pending_doctors']=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='doctor' AND status='pending'")->fetchColumn();$pending=$pdo->query("SELECT id,name,email FROM users WHERE role='doctor' AND status='pending' ORDER BY created_at")->fetchAll();} else $pending=[];
json_out(['user'=>$u,'appointments'=>$appointments,'stats'=>$stats,'pending_doctors'=>$pending,'csrf'=>csrf()]);
