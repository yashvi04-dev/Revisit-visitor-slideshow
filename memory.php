<?php
require __DIR__.'/common.php';
$t=$_COOKIE['revisit_token']??'';
if(!is_string($t)||!preg_match('/^[a-f0-9]{64}$/D',$t)){http_response_code(404);exit;}
$p=q('SELECT photos.mime,photos.data FROM photos JOIN visitors ON visitors.id=photos.visitor_id WHERE photos.id=? AND visitors.token=?',[(int)($_GET['id']??0),hash('sha256',$t)])->fetch();
if(!$p){http_response_code(404);exit;}
header('Content-Type: '.$p['mime']);echo $p['data'];