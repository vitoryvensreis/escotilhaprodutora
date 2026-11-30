<?php
declare(strict_types=1);
require __DIR__.'/_data.php';
header('Content-Type: application/xml; charset=utf-8');
function xml(string $s):string{return htmlspecialchars($s,ENT_XML1|ENT_QUOTES,'UTF-8');}
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">';
foreach(['/','/privacidade.php','/termos.php'] as $path)echo '<url><loc>https://escotilhaprodutora.com'.xml($path).'</loc></url>';
$seen=[];
foreach(catalog() as $item){if($item['kind']!=='video'||!($id=videoId($item['url']))||isset($seen[$id]))continue;$seen[$id]=true;
$title=$item['title'];$desc=trim($item['description'])?:'Projeto do portfólio audiovisual da Escotilha Produtora: '.$title;
echo '<url><loc>https://escotilhaprodutora.com/video.php?v='.xml($id).'</loc><video:video><video:thumbnail_loc>https://i.ytimg.com/vi/'.xml($id).'/hqdefault.jpg</video:thumbnail_loc><video:title>'.xml($title).'</video:title><video:description>'.xml($desc).'</video:description><video:player_loc>https://www.youtube-nocookie.com/embed/'.xml($id).'</video:player_loc></video:video></url>';
}
echo '</urlset>';
