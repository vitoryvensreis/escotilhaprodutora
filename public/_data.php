<?php
declare(strict_types=1);
function initialItems(): array {
    $out=[]; foreach(['DAyq4TY4QSQ','qehZpJhJ28Q','5c2XzpFifc4','nCJxL3P-ZE8','SzyzNnmdNL0','RJ36NXgaq9Q'] as $i=>$id) $out[]=['kind'=>'video','title'=>'Projeto audiovisual '.str_pad((string)($i+1),2,'0',STR_PAD_LEFT),'url'=>'https://www.youtube.com/watch?v='.$id,'description'=>'','position'=>$i+1,'active'=>1];
    $out[]=['kind'=>'link','title'=>'Deliveryzim','url'=>'https://deliveryzim.com.br/','description'=>'Cardápio digital, pedidos online e gestão de restaurantes.','position'=>7,'active'=>1];
    $out[]=['kind'=>'link','title'=>'Task','url'=>'https://task.escotilhaprodutora.com/','description'=>'Organização de demandas, projetos e fluxos de trabalho.','position'=>8,'active'=>1];
    return $out;
}
function configPath(): string { return '/home/escotilhaprodutora/.escotilha.env.json'; }
function db(): PDO {
    static $pdo=null;
    if($pdo) return $pdo;
    $c=json_decode(file_get_contents(configPath()),true,512,JSON_THROW_ON_ERROR);
    return $pdo=new PDO('mysql:host=127.0.0.1;dbname=escotilha;charset=utf8mb4','escotilhauser',$c['db_password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
}
function catalog(): array {
    if(!is_readable(configPath())) return initialItems();
    try { return db()->query('SELECT * FROM portfolio WHERE active=1 ORDER BY position,id')->fetchAll(); }
    catch(Throwable $e){error_log('Escotilha: catálogo indisponível'); return initialItems();}
}
function videoId(string $url): ?string {
    $u=parse_url($url); if(!$u || ($u['scheme']??'')!=='https')return null;
    $host=strtolower($u['host']??''); $path=$u['path']??''; $id='';
    if($host==='youtu.be') $id=trim($path,'/');
    elseif(in_array($host,['www.youtube.com','youtube.com','m.youtube.com'],true)) {parse_str($u['query']??'',$q);$id=$q['v']??''; if(!is_string($id))return null; if(preg_match('~^/(?:embed|shorts)/([^/]+)$~',$path,$m))$id=$m[1];}
    return preg_match('/^[A-Za-z0-9_-]{11}$/D',$id)?$id:null;
}
function validLink(string $url): bool {return strlen($url)<=500 && filter_var($url,FILTER_VALIDATE_URL)!==false && parse_url($url,PHP_URL_SCHEME)==='https';}
