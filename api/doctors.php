<?php
require __DIR__.'/bootstrap.php';
$q=$pdo->query("SELECT id,name FROM users WHERE role='doctor' AND status='active' ORDER BY name");
json_out(['doctors'=>$q->fetchAll()]);
