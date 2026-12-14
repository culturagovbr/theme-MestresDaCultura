<?php

namespace MestresDaCultura\Hooks;

use MDC\Plugin;
use MDC\Services;
use MapasCulturais\App;
use MapasCulturais\Exceptions\PermissionDenied;
use MapasCulturais\i;

/**
 * A curadoria das árvores: a página no painel, o item no menu de administração e os ícones do programa.
 */
final class TreeCuration
{
    static function register(Plugin $plugin): void
    {
        self::addTreeCurationPage($plugin);
    }

    // Curadoria das árvores: página no painel, com a árvore pedida em `tree`, e item no grupo de administração, só para
    // curadores e só no subsite dos Mestres.
    private static function addTreeCurationPage(Plugin $plugin): void
    {
        $app = App::i();

        $app->hook('GET(panel.mdc-tree-curation)', function () use ($app) {
            /** @var \MapasCulturais\Controllers\Panel $this */
            // Fora do subsite dos Mestres, a página não existe, nem pede login.
            if (!Plugin::isTheme()) {
                $app->pass();
            }

            $this->requireAuthentication();

            if (!Services\Curators::includes()) {
                throw new PermissionDenied($app->user, null, i::__('Curadoria das Árvores'));
            }

            $tree = Services\CurationTrees::requested($this->data['tree'] ?? null);
            $app->view->jsObject['config']['mdcCurationTree'] = Services\CurationTrees::forPage($tree);
            $app->view->enqueueScript('app-v2', 'mdc-tree-curation', 'js/tree-curation.js');

            $this->render('mdc-tree-curation', ['tree' => $tree]);
        });

        $app->hook('panel.nav', function (&$nav) use ($app) {
            if (!Plugin::isTheme() || !isset($nav['admin'])) {
                return;
            }

            $nav['admin']['items'][] = [
                'route' => 'panel/mdc-tree-curation',
                'icon' => 'mdc-tree',
                'label' => i::__('Curadoria das Árvores'),
                'condition' => fn () => Services\Curators::includes(),
            ];
        });

        $app->hook('component(mc-icon).iconset', function (&$iconset) {
            $iconset['mdc-tree'] = 'mdi:file-tree-outline';
            $iconset['mdc-zoom-in'] = 'mdi:plus';
            $iconset['mdc-zoom-out'] = 'mdi:minus';
            $iconset['mdc-not-proven'] = 'mdi:close-circle';
            $iconset['mdc-certificate'] = 'mdi:certificate';
            $iconset['mdc-id-card'] = 'mdi:card-account-details';
        });
    }
}
