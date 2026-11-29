<?php require 'common.php'; $p=q('SELECT mime,data FROM photos WHERE id=?',[(int)($_GET['id']??0)])->fetch();if(!$p){http_response_code(404);exit;}header('Content-Type: '.$p['mime']);echo $p['data'];
