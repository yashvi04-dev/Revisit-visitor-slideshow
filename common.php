<?php
session_start();
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function check(){if(!hash_equals(csrf(),$_POST['csrf']??''))throw new RuntimeException('Invalid request token.');}
function field(){echo '<input type="hidden" name="csrf" value="'.h(csrf()).'">';}
function config(){static $c;return $c??=require __DIR__.'/config.local.php';}
function db(){static $d;if(!$d){$c=config();$d=new PDO('mysql:host='.$c['host'].';dbname='.$c['name'].';charset=utf8mb4',$c['user'],$c['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);}return $d;}
function q($sql,$args=[]){$s=db()->prepare($sql);$s->execute($args);return $s;}
function admin(){return !empty($_SESSION['admin']);}
function login(){if(!hash_equals(config()['admin'],$_POST['password']??''))throw new RuntimeException('Incorrect password.');session_regenerate_id(true);$_SESSION['admin']=true;}
function go($url='index.php'){header('Location: '.$url);exit;}
function fail($e){try{if(db()->inTransaction())db()->rollBack();}catch(Throwable $ignored){}return $e instanceof PDOException?'Database operation failed.':$e->getMessage();}
function head($title){echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).'</title><link rel="stylesheet" href="style.css"><body><main><nav><a class="brand" href="index.php">'.h($title).'</a><a href="admin.php">Control room</a></nav>';}
function foot(){echo '</main></body></html>';}
