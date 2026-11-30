<?php
declare(strict_types=1);
function esc(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function topo(string $titulo, string $descricao, string $path='', array $schema=[], string $image='/assets/img/logo_preta.svg'): void {
    $nonce=base64_encode(random_bytes(18));
    $canonical='https://escotilhaprodutora.com'.($path!==''?$path:parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH));
    $socialImage=str_starts_with($image,'https://')?$image:'https://escotilhaprodutora.com'.$image;
    $admin=str_starts_with($_SERVER['REQUEST_URI']??'','/admin');
    if($admin)header('X-Robots-Tag: noindex, nofollow');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-{$nonce}' https://www.youtube.com https://s.ytimg.com; style-src 'self'; img-src 'self' https://i.ytimg.com; frame-src https://www.youtube-nocookie.com https://www.youtube.com; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="<?= esc($descricao) ?>"><meta name="referrer" content="strict-origin-when-cross-origin"><meta name="robots" content="<?=$admin?'noindex,nofollow':'index,follow,max-image-preview:large,max-video-preview:-1'?>"><link rel="canonical" href="<?=esc($canonical)?>"><meta property="og:locale" content="pt_BR"><meta property="og:site_name" content="Escotilha Produtora"><meta property="og:type" content="website"><meta property="og:title" content="<?=esc($titulo)?>"><meta property="og:description" content="<?=esc($descricao)?>"><meta property="og:url" content="<?=esc($canonical)?>"><meta property="og:image" content="<?=esc($socialImage)?>"><meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="<?=esc($titulo)?>"><meta name="twitter:description" content="<?=esc($descricao)?>"><meta name="twitter:image" content="<?=esc($socialImage)?>"><?php if($schema):?><script type="application/ld+json" nonce="<?=esc($nonce)?>"><?=json_encode($schema,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR)?></script><?php endif;?><meta name="theme-color" content="#111110"><title><?= esc($titulo) ?></title><link rel="icon" href="/assets/img/logo_preta.svg" type="image/svg+xml"><link rel="stylesheet" href="/assets/css/site.css?v=3"><script defer src="/assets/js/site.js?v=3"></script></head><body>
<a class="skip" href="#conteudo">Ir para o conteúdo</a>
<header class="header"><div class="wrap nav"><a class="brand" href="/" aria-label="Escotilha Produtora, início"><img src="/assets/img/logo_branca.svg" alt="Escotilha" width="112" height="50"></a><nav aria-label="Navegação principal"><a href="/#trabalhos">Trabalhos</a><a href="/#solucoes">Soluções</a><a href="/#sobre">Sobre</a><a class="nav-cta" href="/#contato">Contato</a></nav></div></header>
<?php }
function rodape(): void { ?>
<footer class="footer"><div class="wrap footer-grid"><a class="brand" href="/"><img src="/assets/img/logo_branca.svg" alt="Escotilha" width="112" height="50"></a><div><strong>ESCOTILHA PRODUTORA LTDA</strong><p>Fortaleza, Ceará · Brasil</p><p><a href="tel:+5585921627669">+55 (85) 92162-7669</a></p></div><div class="footer-links"><a href="/privacidade.php">Política de Privacidade</a><a href="/termos.php">Termos de Uso</a><small>© <?= date('Y') ?> Escotilha Produtora</small></div></div></footer></body></html>
<?php }
