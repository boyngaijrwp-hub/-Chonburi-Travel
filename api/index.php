<?php
declare(strict_types=1);
// API อ่านอย่างเดียว: ส่งรายการสถานที่ท่องเที่ยวจากฐานข้อมูล (ไม่มีระบบเข้าสู่ระบบหรือแก้ไขข้อมูลผ่านเว็บ)
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function reply($data,int $code=200): void {http_response_code($code);echo json_encode($data,JSON_UNESCAPED_UNICODE);exit;}
set_exception_handler(function(Throwable $e){error_log((string)$e);reply(['error'=>'ระบบขัดข้อง กรุณาตรวจสอบการตั้งค่าฐานข้อมูลบนเซิร์ฟเวอร์'],500);});
if(!file_exists(__DIR__.'/config.php')) reply(['error'=>'ยังไม่ได้ตั้งค่า api/config.php'],503);
$config=require __DIR__.'/config.php';
$action=$_GET['action']??'places';
if($action!=='places')reply(['error'=>'ไม่พบคำสั่ง'],404);
if(($_SERVER['REQUEST_METHOD']??'GET')!=='GET')reply(['error'=>'Method not allowed'],405);
$db=new PDO($config['dsn'],$config['db_user'],$config['db_password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
reply($db->query('SELECT * FROM places ORDER BY name')->fetchAll());
