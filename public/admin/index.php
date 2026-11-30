<?php
declare(strict_types=1);
require dirname(__DIR__).'/_data.php';
require dirname(__DIR__).'/_layout.php';
header('Cache-Control: no-store');
session_set_cookie_params(['secure'=>true,'httponly'=>true,'samesite'=>'Strict','path'=>'/admin/']);
ini_set('session.use_strict_mode','1');session_start();
$_SESSION['csrf']??=bin2hex(random_bytes(32));
if(isset($_SESSION['last']) && time()-$_SESSION['last']>1800){unset($_SESSION['uid']);}
$_SESSION['last']=time();
$error='';$items=[];$users=[];
try{
if(!is_readable(configPath()))throw new RuntimeException('setup');
$p=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??'')))throw new DomainException('Sessão expirada. Recarregue a página.');
 $action=$_POST['action']??'';
 if($action==='login'){
  $ip=hash('sha256',$_SERVER['REMOTE_ADDR']??'unknown');$now=time();
  $s=$p->prepare('INSERT INTO admin_attempts(ip_hash,attempts,window_start) VALUES(?,1,?) ON DUPLICATE KEY UPDATE attempts=IF(window_start < ?,1,attempts+1),window_start=IF(window_start < ?,?,window_start)');
  $s->execute([$ip,$now,$now-900,$now-900,$now]);
  $s=$p->prepare('SELECT attempts FROM admin_attempts WHERE ip_hash=?');$s->execute([$ip]);if((int)$s->fetchColumn()>8)throw new DomainException('Muitas tentativas. Tente novamente em 15 minutos.');
  $s=$p->prepare('SELECT id,password_hash FROM admin_users WHERE email=?');$s->execute([strtolower(trim((string)($_POST['email']??'')))]);$u=$s->fetch();
  if(!$u||!password_verify((string)($_POST['password']??''),$u['password_hash']))throw new DomainException('E-mail ou senha inválidos.');
  session_regenerate_id(true);$_SESSION['uid']=$u['id'];$_SESSION['csrf']=bin2hex(random_bytes(32));$p->prepare('DELETE FROM admin_attempts WHERE ip_hash=?')->execute([$ip]);
 } elseif(!empty($_SESSION['uid'])){
  if($action==='logout'){$_SESSION=[];session_destroy();header('Location: /admin/');exit;}
  if($action==='save'){
   $kind=(string)($_POST['kind']??'');$title=trim((string)($_POST['title']??''));$url=trim((string)($_POST['url']??''));$desc=trim((string)($_POST['description']??''));$pos=filter_var($_POST['position']??'',FILTER_VALIDATE_INT);$active=isset($_POST['active'])?1:0;$id=(int)($_POST['id']??0);
   if(!in_array($kind,['video','link'],true)||$title===''||mb_strlen($title)>160||mb_strlen($desc)>500||!validLink($url)||($kind==='video'&&!videoId($url))||$pos===false||$pos<0||$pos>100000)throw new DomainException('Confira título, link HTTPS, tipo e ordem. Vídeos devem ser do YouTube.');
   $values=[$kind,$title,$url,$desc,$pos,$active];
   if($id>0){$values[]=$id;$p->prepare('UPDATE portfolio SET kind=?,title=?,url=?,description=?,position=?,active=? WHERE id=?')->execute($values);}
   else $p->prepare('INSERT INTO portfolio(kind,title,url,description,position,active) VALUES(?,?,?,?,?,?)')->execute($values);
  }elseif($action==='user'){
   $email=strtolower(trim((string)($_POST['email']??'')));$pw=(string)($_POST['password']??'');
   if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190||strlen($pw)<12||strlen($pw)>72)throw new DomainException('E-mail válido e senha de 12 a 72 caracteres são obrigatórios.');
   $p->prepare('INSERT INTO admin_users(email,password_hash) VALUES(?,?)')->execute([$email,password_hash($pw,PASSWORD_DEFAULT)]);
  }elseif($action==='password'){
   $s=$p->prepare('SELECT password_hash FROM admin_users WHERE id=?');$s->execute([$_SESSION['uid']]);$old=$s->fetchColumn();$pw=(string)($_POST['password']??'');
   if(!$old||!password_verify((string)($_POST['current']??''),$old)||strlen($pw)<12||strlen($pw)>72)throw new DomainException('Confira a senha atual e a nova senha de 12 a 72 caracteres.');
   $p->prepare('UPDATE admin_users SET password_hash=? WHERE id=?')->execute([password_hash($pw,PASSWORD_DEFAULT),$_SESSION['uid']]);session_regenerate_id(true);
  }else throw new DomainException('Ação inválida.');
 } else throw new DomainException('Faça login.');
 header('Location: /admin/?ok=1');exit;
}
}catch(DomainException $e){$error=$e->getMessage();}catch(Throwable $e){$error='Painel indisponível ou operação não concluída. Confira a configuração ou se o e-mail já existe.';error_log('Escotilha: falha no painel');}
if(!empty($_SESSION['uid'])&&isset($p)){try{$items=$p->query('SELECT * FROM portfolio ORDER BY position,id')->fetchAll();$users=$p->query('SELECT email FROM admin_users ORDER BY email')->fetchAll();}catch(Throwable $e){$error='Não foi possível carregar o painel.';}}
function token():void{?><input type="hidden" name="csrf" value="<?=esc($_SESSION['csrf'])?>"><?php }
function editor(array $i):void{?><form method="post" class="edit-form"><?php token();?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($i['id']??0) ?>"><label>Tipo<select name="kind"><option value="video" <?=($i['kind']??'')==='video'?'selected':''?>>Vídeo YouTube</option><option value="link" <?=($i['kind']??'')==='link'?'selected':''?>>Link / sistema</option></select></label><label>Título<input name="title" required maxlength="160" value="<?=esc($i['title']??'')?>"></label><label>Link HTTPS<input type="url" name="url" required maxlength="500" value="<?=esc($i['url']??'')?>"></label><label>Descrição<textarea name="description" maxlength="500"><?=esc($i['description']??'')?></textarea></label><label>Ordem<input type="number" name="position" min="0" max="100000" value="<?=(int)($i['position']??0)?>" required></label><label class="check"><input type="checkbox" name="active" <?=($i['active']??1)?'checked':''?>> Publicado</label><button class="button primary">Salvar</button></form><?php }
topo('Painel | Escotilha','Administração do portfólio');
?>
<main class="wrap admin" id="conteudo"><h1>Painel Escotilha</h1><?php if($error):?><p role="alert" class="alert"><?=esc($error)?></p><?php elseif(isset($_GET['ok'])):?><p role="status">Operação concluída.</p><?php endif;?>
<?php if(empty($_SESSION['uid'])):?><form method="post" class="edit-form login"><?php token();?><input type="hidden" name="action" value="login"><label>E-mail<input type="email" name="email" autocomplete="username" required></label><label>Senha<input type="password" name="password" autocomplete="current-password" required></label><button class="button primary">Entrar</button></form>
<?php else:?><form method="post"><?php token();?><input type="hidden" name="action" value="logout"><button class="button secondary">Sair</button></form><h2>Adicionar projeto ou link</h2><?php editor([]);?><h2>Conteúdo publicado e oculto</h2><?php foreach($items as $i):?><details><summary><?=esc($i['title'])?> — <?=$i['active']?'Publicado':'Oculto'?></summary><?php editor($i);?></details><?php endforeach;?><h2>Administradores</h2><?php foreach($users as $u):?><p><?=esc($u['email'])?></p><?php endforeach;?><form method="post" class="edit-form"><?php token();?><input type="hidden" name="action" value="user"><label>Novo e-mail<input type="email" name="email" required></label><label>Senha inicial<input type="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required></label><button class="button primary">Adicionar administrador</button></form><h2>Alterar minha senha</h2><form method="post" class="edit-form"><?php token();?><input type="hidden" name="action" value="password"><label>Senha atual<input type="password" name="current" autocomplete="current-password" required></label><label>Nova senha<input type="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required></label><button class="button primary">Alterar senha</button></form><?php endif;?></main><?php rodape();?>
