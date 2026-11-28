<?php
require __DIR__.'/app/bootstrap.php';require __DIR__.'/app/auth.php';require __DIR__.'/app/transactions.php';
$user=currentUser($db);$page=$_GET['page']??($user?'dashboard':'login');$allowed=['login','register','dashboard','send','cashout','recharge','payment','history','profile'];if(!in_array($page,$allowed,true))$page='dashboard';if(!$user&&!in_array($page,['login','register']))go('login');if($user&&in_array($page,['login','register']))go('dashboard');
$error='';$success=$_SESSION['flash']??'';unset($_SESSION['flash']);
if($_SERVER['REQUEST_METHOD']==='POST'){try{checkCsrf();$action=$_POST['action']??'';if(in_array($action,['login','register','logout','password'],true))auth($db,$action,$user);elseif($user)transfer($db,(int)$user['id'],$action,$_POST);else throw new DomainException('Please sign in.');$_SESSION['flash']='Operation completed successfully.';go($action==='password'?'profile':'dashboard');}catch(DomainException $ex){$error=$ex->getMessage();}catch(Throwable $ex){error_log($ex->getMessage());$error='Operation failed. No incomplete transfer was committed.';}}
require __DIR__.'/app/view.php';
