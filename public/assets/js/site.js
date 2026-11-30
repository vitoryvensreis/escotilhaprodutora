'use strict';
document.querySelectorAll('.video-trigger').forEach(button => {
  button.addEventListener('click', () => {
    const id = button.dataset.video;
    if (!/^[A-Za-z0-9_-]{11}$/.test(id || '')) return;
    const iframe = document.createElement('iframe');
    iframe.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0';
    iframe.title = button.dataset.title || 'Vídeo do portfólio';
    iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; fullscreen';
    iframe.allowFullscreen = true;
    iframe.referrerPolicy = 'strict-origin-when-cross-origin';
    button.replaceWith(iframe);
    iframe.focus();
  });
});
