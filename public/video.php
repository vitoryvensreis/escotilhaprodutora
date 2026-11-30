<?php
declare(strict_types=1);
require __DIR__.'/_layout.php';require __DIR__.'/_data.php';
$id=$_GET['v']??'';$item=null;
if(is_string($id)&&preg_match('/^[A-Za-z0-9_-]{11}$/D',$id)){
 foreach(catalog() as $row){if($row['kind']==='video'&&videoId($row['url'])===$id){$item=$row;break;}}
}
if(!$item){http_response_code(404);header('X-Robots-Tag: noindex');topo('Projeto não encontrado | Escotilha','Projeto indisponível.');?><main class="wrap legal" id="conteudo"><h1>Projeto não encontrado</h1><a href="/#trabalhos">Voltar ao portfólio</a></main><?php rodape();exit;}
$desc=trim($item['description'])?:'Assista a '.$item['title'].' no portfólio audiovisual da Escotilha Produtora, em Fortaleza, Ceará.';
topo($item['title'].' | Escotilha Produtora',$desc,'/video.php?v='.$id,[],'https://i.ytimg.com/vi/'.$id.'/hqdefault.jpg');
?>
<main class="wrap watch-page" id="conteudo"><a href="/#trabalhos">Voltar ao portfólio</a><h1><?=esc($item['title'])?></h1><div class="watch-player"><iframe title="<?=esc($item['title'])?>" src="https://www.youtube-nocookie.com/embed/<?=esc($id)?>?playsinline=1&amp;rel=0&amp;origin=https%3A%2F%2Fescotilhaprodutora.com" referrerpolicy="strict-origin-when-cross-origin" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe></div><p><?=esc($desc)?></p><div class="actions"><a class="button secondary" href="<?=esc($item['url'])?>" target="_blank" rel="noopener noreferrer">Assistir no YouTube</a><a class="button primary" href="/#trabalhos">Ver outros projetos</a></div></main><?php rodape();?>
