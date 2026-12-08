<?php

use Flarum\Extend;
use Flarum\Frontend\Document;

// Chrome 158 (2026-11-17) a retiré XSLTProcessor. L'aperçu de s9e/text-formatter,
// compilé dans forum.js, l'instancie au chargement : l'exception arrête forum.js
// avant que les extensions ne s'enregistrent, et le forum perd toutes ses fonctions,
// y compris le bouton de connexion OIDC.
//
// ponytail: polyfill officiel de Chrome (xslt-polyfill 1.0.38, BSD-3), chargé
// seulement si le navigateur n'a plus XSLT. À retirer quand s9e/text-formatter
// n'utilisera plus XSLTProcessor côté navigateur.
$xsltPolyfill = function (Document $document) {
    $document->head[] = '<script>if (!("XSLTProcessor" in window)) {'
        . 'window.xsltUsePolyfillOnlyIfNeeded = true;'
        . 'document.write(\'<script src="/custom/xslt-polyfill-1.0.38.min.js"><\/script>\');'
        . '}</script>';
};

return [
    (new FoF\Redis\Extend\Redis([
        'host' => 'redis',
        'password' => null,
        'port' => 6379,
        'database' => 1,
    ]))->disable(['queue']),

    (new Extend\Frontend('forum'))->content($xsltPolyfill),
    (new Extend\Frontend('admin'))->content($xsltPolyfill),
];
