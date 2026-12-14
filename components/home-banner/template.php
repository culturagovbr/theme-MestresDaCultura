<?php
/**
 * @var MapasCulturais\App $app
 * @var MestresDaCultura\Theme $this
 */

use MapasCulturais\i;

// Os números vêm do plugin MDC: mestres (MasterShowcase) e festejos publicados (FestivitySeal).

// Artes do portfólio nas laterais da faixa.
$arts = ['circles' => 'circulos', 'palm' => 'planta-oliva', 'star' => 'estrela', 'spiral' => 'espiral', 'leaf' => 'planta-terra', 'star-blue' => 'estrela-azul', 'pebble' => 'seixo'];
?>
<section class="tema-banner">
    <?php foreach ($arts as $class => $name): ?>
        <img class="tema-banner__art tema-banner__art--<?= $class ?>" src="<?= $this->asset("img/portfolio/{$name}.svg", false) ?>" alt="">
    <?php endforeach; ?>

    <h1><?= $this->text('title', i::__('Plataforma das Culturas Tradicionais e Populares do Brasil')) ?></h1>
    <p class="tema-banner__subtitle"><?= $this->text('subtitle', i::__('Rede Nacional de Mestras e Mestres<br>Festejos Populares do Brasil')) ?></p>
    <p><?= $this->text('description', i::__('Cadastre-se, dê visibilidade ao seu trabalho e fortaleça os vínculos comunitários das culturas tradicionais e populares do Brasil.')) ?></p>

    <div class="badges">
        <div class="badge">
            <strong>{{ counts.masters }}</strong>
            <span><?php i::_e('Mestras e Mestres cadastrados') ?></span>
        </div>
        <div class="badge">
            <strong>{{ counts.festivities }}</strong>
            <span><?php i::_e('Festejos Populares cadastrados') ?></span>
        </div>
    </div>
</section>
