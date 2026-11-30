<?php
declare(strict_types=1);
function esc(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function topo(string $titulo, string $descricao): void {
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' https://i.ytimg.com; frame-src https://www.youtube-nocookie.com; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
?>
<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="<?= esc($descricao) ?>"><meta name="theme-color" content="#111110"><title><?= esc($titulo) ?></title><link rel="icon" href="/assets/img/logo_preta.svg" type="image/svg+xml"><link rel="stylesheet" href="/assets/css/site.css"><script defer src="/assets/js/site.js"></script></head><body>
<a class="skip" href="#conteudo">Ir para o conteúdo</a>
<header class="header"><div class="wrap nav"><a class="brand" href="/" aria-label="Escotilha Produtora, início"><img src="/assets/img/logo_branca.svg" alt="Escotilha" width="112" height="50"></a><nav aria-label="Navegação principal"><a href="/#trabalhos">Trabalhos</a><a href="/#solucoes">Soluções</a><a href="/#sobre">Sobre</a><a class="nav-cta" href="/#contato">Contato <span aria-hidden="true">↗</span></a></nav></div></header>
<?php }
function rodape(): void { ?>
<footer class="footer"><div class="wrap footer-grid"><a class="brand" href="/"><img src="/assets/img/logo_branca.svg" alt="Escotilha" width="112" height="50"></a><div><strong>ESCOTILHA PRODUTORA LTDA</strong><p>Fortaleza, Ceará · Brasil</p><p><a href="tel:+5585921627669">+55 (85) 92162-7669</a></p></div><div class="footer-links"><a href="/privacidade.php">Política de Privacidade</a><a href="/termos.php">Termos de Uso</a><small>© <?= date('Y') ?> Escotilha Produtora</small></div></div></footer></body></html>
<?php }
