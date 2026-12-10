for (const link of document.querySelectorAll('#dokuwiki__content a.urlextern[href]')) {
    if (link.origin === window.location.origin || !['https:', 'http:'].includes(link.protocol)) continue;
    link.dataset.canvasExternalLink = '';
    if (!link.target) link.target = '_blank';
    if (link.target === '_blank') link.relList.add('noopener');
}
