<?php
declare(strict_types=1);
ini_set('display_errors','0');
date_default_timezone_set('Asia/Kolkata');
header('Content-Type: application/json');
header('Cache-Control: no-store');
function finish(array $result,int $code=200):never {
    http_response_code($code);
    echo json_encode($result);
    exit;
}
function fail(string $error,int $code=400):never {finish(['error'=>$error],$code);}
function val(string $key,int $max=180,bool $required=true):string {
    $raw=$_POST[$key]??'';
    if(!is_string($raw)||!preg_match('//u',$raw))fail('Invalid field.');
    $v=trim($raw);
    if(($required && $v==='')||strlen($v)>$max)fail("Check field: $key.");
    return $v;
}
function day(string $key):string {
    $s=val($key,10);
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$s);
    if(!$d||$d->format('Y-m-d')!==$s)fail('Invalid date.');
    return $s;
}
$base=dirname(__DIR__);
$c=require is_file("$base/config.php")?"$base/config.php":"$base/config.example.php";
$dir="$base/requests";
$ready=$c['ready'] && is_dir($dir) && is_writable($dir) && $c['reading']>0;
$payee=is_file(__DIR__.'/paytm.png')?trim($c['payee']):'';
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Strict','cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','use_strict_mode'=>true]);
$token=$_SESSION['token']??=bin2hex(random_bytes(24));
$today=date('Y-m-d');
if($_SERVER['REQUEST_METHOD']==='GET')finish(compact('ready','token','today','payee')+['reading'=>$c['reading'],'sun'=>$c['sun']]);
if(!$ready)fail('Requests closed.',503);
if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals($token,val('token'))||val('consent')!=='yes')fail('Reload and agree to the terms.',403);
if(time()-($_SESSION['last']??0)<10)fail('Please wait ten seconds.',429);
$item=val('item');
$name=val('name',320);
$email=val('email');
if(!filter_var($email,FILTER_VALIDATE_EMAIL))fail('Check your email.');
$data=compact('item','name','email')+['received'=>date(DATE_ATOM),'consent'=>true];
if($item==='booking'){
    $dob=day('dob');$date=day('date');
    if($dob>$today||$date<$today)fail('Check dates.');
    $time=isset($_POST['unknown'])?'unknown':val('time');
    if($time!=='unknown'&&!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/D',$time))fail('Check birth time.');
    $data+=compact('dob','date','time')+['place'=>val('place',600),'topic'=>val('topic',2400,false),'fee'=>$c['reading']];
}else{
    if(!in_array($item,['reading','sun'],true)||!$payee||$c[$item]<=0)fail('Payments closed.');
    if($item==='reading'){
        $id=strtoupper(val('booking',16));
        if(!preg_match('/^[A-F0-9]{16}$/D',$id)||!is_file("$dir/$id.json"))fail('Check booking ID and email.');
        $b=json_decode(file_get_contents("$dir/$id.json"),true);
        if(($b['item']??'')!=='booking'||strcasecmp($b['email'],$email))fail('Check booking ID and email.');
        $data['booking']=$id;
    }
    $utr=val('utr',35);
    if(!preg_match('/^[a-zA-Z0-9]{8,35}$/D',$utr))fail('Check payment reference.');
    $data+=['utr'=>$utr,'expected'=>$c[$item],'status'=>'unverified'];
}
$id=strtoupper(bin2hex(random_bytes(8)));
umask(0077);
$file=fopen("$dir/$id.json",'xb');
$json=json_encode($data,JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);
if(!$file||fwrite($file,$json)!==strlen($json)||!fclose($file))fail('Could not save request.',503);
$_SESSION['last']=time();
if(function_exists('mail') && filter_var($c['notify'],FILTER_VALIDATE_EMAIL)){
    @mail($c['notify'],"Surya House request $id","Review $id.json in your private requests directory.");
}
finish(['id'=>$id]);
