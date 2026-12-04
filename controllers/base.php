<?php
// PHP 8.1+; no publicar cuentas de demostración en producción.
date_default_timezone_set('America/Lima');
ini_set('session.use_strict_mode','1');
session_name('animal_life_v2');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off']);
session_start();
try { require_once __DIR__.'/../config/conexion.php'; } catch (PDOException $ex) { error_log($ex->getMessage()); http_response_code(503); exit('No se pudo conectar a la base de datos. Revisa la instalación y la configuración.'); } require_once __DIR__.'/../models/Datos.php';
function e($x):string{return htmlspecialchars((string)$x,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function go(string $url):never{header('Location: '.$url, true,303);exit;}
function flash(string $m,string $type='success'):void{$_SESSION['flash']=[$m,$type];}
function fail(string $m):never{throw new DomainException($m);}
function csrf():string{return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function token():void{echo '<input type="hidden" name="csrf" value="'.e(csrf()).'">';}
function checkPost():void{if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Solicitud no autorizada.');}}
function user():?array {static $loaded=false,$u=null;if(!$loaded){$loaded=true;if(isset($_SESSION['uid']))$u=one("SELECT u.id_usuario,u.nombre,u.id_propietario,r.nombre rol FROM usuarios u JOIN roles r USING(id_rol) LEFT JOIN propietarios p ON u.id_propietario=p.id_propietario WHERE u.id_usuario=? AND u.estado=1 AND (r.nombre<>'Propietario' OR p.activo=1)",[$_SESSION['uid']]);}return $u;}
function role():string{return user()['rol']??'';}
function uid():int{return (int)(user()['id_usuario']??0);}
function owner():int{return (int)(user()['id_propietario']??0);}
function allowed(array $r):bool{return in_array(role(),$r,true);}
function auth(array $r=[]):void{header('Cache-Control: no-store');if(!user())go('login.php');if($r&&!allowed($r)){http_response_code(403);exit('No tienes permiso para acceder a este módulo.');}}
function field(string $k,int $max=255,bool $required=true):string{$v=trim((string)($_POST[$k]??''));if(($required&&$v==='')||strlen($v)>$max*4||preg_match_all('/./us',$v)>$max)fail('Revisa el campo '.$k.'.');return $v;}
function id(string $k,bool $optional=false):?int{$v=$_POST[$k]??'';if($optional&&$v==='')return null;$i=filter_var($v,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$i)fail('Selecciona '.$k.'.');return $i;}
function choice(string $k,array $values):string{$v=field($k);if(!in_array($v,$values,true))fail('Valor no válido: '.$k);return $v;}
function number(string $k,float $min,float $max,bool $optional=false):?float{$v=trim((string)($_POST[$k]??''));if($optional&&$v==='')return null;if(!is_numeric($v)||!is_finite((float)$v)||(float)$v<$min||(float)$v>$max)fail('Valor no válido: '.$k);return (float)$v;}
function dateval(string $k,bool $optional=false):?string{$v=field($k,10,!$optional);if($optional&&$v==='')return null;$d=DateTimeImmutable::createFromFormat('!Y-m-d',$v);if(!$d||$d->format('Y-m-d')!==$v)fail('Fecha no válida.');return $v;}
function active(string $table,string $key,int $id,string $flag='activo'):array{return one("SELECT * FROM $table WHERE $key=? AND $flag=1",[$id])??throw new DomainException('El registro seleccionado no está disponible.');}
function money($v):string{return 'S/ '.number_format((float)$v,2);}
function postButton(string $action,int $id,string $label,string $class='primary',string $extra=''):void{echo '<form method="post" class="inline"'.(in_array($class,['danger','reject'])?' data-confirm="¿Confirmas esta acción?"':'').'>';token();echo '<input type="hidden" name="action" value="'.e($action).'"><input type="hidden" name="id" value="'.$id.'">'.$extra.'<button class="btn '.e($class).'">'.e($label).'</button></form>';}
function badge(string $v):string{$c=match($v){'Aceptada','Confirmada','Registrado','Activo'=>'green','Rechazada','Cancelada','Anulado','Inactivo'=>'red','Pendiente'=>'amber','Atendida'=>'purple',default=>'blue'};return '<span class="badge '.$c.'">'.e($v).'</span>';}
function nav():array{return ['dashboard.php'=>['Resumen',['Administrador','Recepcionista','Veterinario','Propietario']], 'usuarios.php'=>['Usuarios',['Administrador']], 'propietarios.php'=>['Propietarios',['Administrador','Recepcionista','Veterinario','Propietario']], 'mascotas.php'=>['Mascotas',['Administrador','Recepcionista','Veterinario','Propietario']], 'catalogo.php'=>['Servicios',['Administrador','Recepcionista','Veterinario']], 'solicitudes.php'=>['Solicitudes',['Administrador','Recepcionista','Propietario']], 'citas.php'=>['Agenda de citas',['Administrador','Recepcionista','Veterinario','Propietario']], 'atenciones.php'=>['Atenciones',['Administrador','Veterinario']], 'pagos.php'=>['Pagos',['Administrador','Recepcionista']], 'reportes.php'=>['Reportes',['Administrador','Recepcionista','Veterinario']]];}
function start(string $title,bool $public=false):void{$GLOBALS['public_layout']=$public;require __DIR__.'/../views/layouts/header.php';}
function finishPage():void{$public=$GLOBALS['public_layout']??false;require __DIR__.'/../views/layouts/footer.php';}
function formField(string $name,string $label,string $type='text',$value='',array $opts=[],bool $required=true):void{echo '<label>'.e($label);$req=$required?' required':'';if($type==='select'){echo '<select name="'.e($name).'"'.$req.'><option value="">Seleccionar</option>';foreach($opts as $k=>$v)echo '<option value="'.e($k).'"'.((string)$k===(string)$value?' selected':'').'>'.e($v).'</option>';echo '</select>';}elseif($type==='textarea'){echo '<textarea name="'.e($name).'"'.$req.'>'.e($value).'</textarea>';}else{echo '<input name="'.e($name).'" type="'.e($type).'" value="'.e($value).'"'.$req.($type==='number'?' step="any"':'').($name==='dni'?' pattern="[0-9]{8}" maxlength="8"': '').($name==='telefono'?' pattern="[0-9+ ()-]{7,20}"':'').($type==='file'?' accept="image/jpeg,image/png,image/webp"':''). '>'; }echo '</label>';}
function tableStart(array $cols):void{echo '<div class="table-wrap"><table><thead><tr>';foreach($cols as $c)echo '<th>'.e($c).'</th>';echo '</tr></thead><tbody>';}
function cells(array $cols):void{echo '<tr>';foreach($cols as $v)echo '<td>'.e($v).'</td>';}
function tableEnd():void{echo '</tbody></table></div>';}
function filterBox():void{echo '<label class="search">Buscar en el listado<input data-filter placeholder="Escribe para filtrar…"></label>';}
function executePost(callable $fn,string $return):void{if($_SERVER['REQUEST_METHOD']!=='POST')return;checkPost();try{$fn();flash('Operación realizada correctamente.');}catch(DomainException $e){flash($e->getMessage(),'error');}catch(PDOException $e){error_log($e->getMessage());flash('No se pudo guardar. Revisa los datos o registros duplicados.','error');}go($return);}
