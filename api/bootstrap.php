<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
  $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
  session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Lax']);
  session_start();
}
if(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')header('Strict-Transport-Security: max-age=31536000; includeSubDomains'); header('X-Content-Type-Options: nosniff'); header('Permissions-Policy: camera=(), microphone=(), geolocation=()'); header("Content-Security-Policy: frame-ancestors 'none'; base-uri 'self'; object-src 'none'"); header('X-Frame-Options: DENY'); header('Referrer-Policy: strict-origin-when-cross-origin');
header('Cache-Control: no-store');
$configFile = dirname(__DIR__).'/config/config.php';
if (!is_file($configFile)) { http_response_code(503); header('Content-Type: application/json'); echo json_encode(['error'=>'Installation required. Open /setup.php']); exit; }
$config=require $configFile;
try { $pdo=new PDO('mysql:host='.$config['db_host'].';dbname='.$config['db_name'].';charset=utf8mb4',$config['db_user'],$config['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); }
catch(Throwable $e){ http_response_code(503); header('Content-Type: application/json'); echo json_encode(['error'=>'Database connection failed. Check installation settings.']); exit; }
function json_out(array $data,int $status=200): never { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data,JSON_UNESCAPED_UNICODE); exit; }
function body(): array { $v=json_decode(file_get_contents('php://input'),true); return is_array($v)?$v:$_POST; }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function require_csrf(): void { $token=$_SERVER['HTTP_X_CSRF_TOKEN']??(body()['_csrf']??''); if(!is_string($token)||!hash_equals(csrf(),$token)) json_out(['error'=>'Security token expired. Refresh and try again.'],419); }
function user(): ?array { return $_SESSION['user']??null; }
function require_user(): array { $u=user(); if(!$u) json_out(['error'=>'Please sign in first.'],401); return $u; }
function require_role(array $roles): array { $u=require_user(); if(!in_array($u['role'],$roles,true)) json_out(['error'=>'You are not allowed to perform this action.'],403); return $u; }
function clean_string($v,int $max=180): string { return function_exists('mb_substr') ? mb_substr(trim((string)$v),0,$max) : substr(trim((string)$v),0,$max); }

function audit(string $action, ?string $type=null, ?int $id=null): void {
  global $pdo; $u=user(); $ip=(string)($_SERVER['REMOTE_ADDR']??'');
  $hash=$ip!==''?hash_hmac('sha256',$ip,(string)($GLOBALS['config']['app_key']??'')):null;
  $q=$pdo->prepare('INSERT INTO audit_logs(actor_id,action,entity_type,entity_id,ip_hash) VALUES(?,?,?,?,?)');
  $q->execute([$u['id']??null,$action,$type,$id,$hash]);
}
function app_url(): string {
  global $config; $url=rtrim((string)($config['app_url']??''),'/');
  if($url==='') { $scheme=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':'http'; $url=$scheme.'://'.($_SERVER['HTTP_HOST']??'localhost'); }
  return $url;
}
function send_notice(string $email, string $subject, string $message, ?string $phone=null): void {
  global $config;
  if(!empty($config['mail']['enabled'])) {
    $autoload=dirname(__DIR__).'/vendor/autoload.php';
    if(is_file($autoload)) {
      require_once $autoload;
      try { $m=new PHPMailer\PHPMailer\PHPMailer(true); $m->isSMTP(); $m->Host=(string)($config['mail']['host']??''); $m->Port=(int)($config['mail']['port']??587); $m->SMTPAuth=true; $m->Username=(string)($config['mail']['username']??''); $m->Password=(string)($config['mail']['password']??''); $enc=(string)($config['mail']['encryption']??'tls'); if($enc==='ssl')$m->SMTPSecure=PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS; else $m->SMTPSecure=PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS; $m->CharSet='UTF-8'; $m->setFrom($config['mail']['from_email'],$config['mail']['from_name']??'CareOrbit'); $m->addAddress($email); $m->Subject=$subject; $m->Body=$message; $m->send(); } catch(Throwable $e) { error_log('CareOrbit email delivery failed: '.$e->getMessage()); }
    } else { $from=(string)($config['mail']['from_email']??''); $fromName=(string)($config['mail']['from_name']??'CareOrbit'); $headers='From: '.mb_encode_mimeheader($fromName).' <'.$from.">\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n"; if($from!=='' && !mail($email,'=?UTF-8?B?'.base64_encode($subject).'?=',$message,$headers))error_log('CareOrbit native mail() delivery failed.'); }
  }
  if($phone && !empty($config['sms']['enabled']) && !empty($config['sms']['endpoint'])) {
    $sc=$config['sms']; $payload=[($sc['to_field']??'to')=>$phone,($sc['message_field']??'message')=>$message];
    if(!empty($sc['api_key'])) $payload[$sc['key_field']??'api_key']=$sc['api_key'];
    $ch=curl_init($sc['endpoint']); curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>12,CURLOPT_SSL_VERIFYPEER=>true]); $resp=curl_exec($ch); if($resp===false) error_log('CareOrbit SMS delivery failed: '.curl_error($ch)); curl_close($ch);
  }
}
function app_key(): string { global $config; $k=base64_decode((string)($config['app_key']??''),true); if($k===false||strlen($k)!==32) json_out(['error'=>'Encryption key is not configured. Contact administrator.'],503); return $k; }
