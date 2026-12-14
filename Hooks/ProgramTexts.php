<?php

namespace MestresDaCultura\Hooks;

use MDC\Plugin;
use MDC\Services;
use MapasCulturais\App;
use MapasCulturais\Entities\Registration;

/**
 * Os textos do programa: o vocabulário, o título das abas e os e-mails de cadastro iniciado e enviado.
 */
final class ProgramTexts
{
    static function register(Plugin $plugin): void
    {
        self::speakOfCadastro();
        self::nameTheTabs($plugin);
        self::sendTheNetworkMails($plugin);
    }

    // Registra os modelos do programa e troca os e-mails de cadastro iniciado e enviado do core pelos da oportunidade
    // da inscrição.
    private static function sendTheNetworkMails(Plugin $plugin): void
    {
        $app = App::i();
        $program = $plugin->programOpportunities();
        $mails = new Services\ProgramMails($program);
        Services\ProgramMails::register();

        $app->hook('sendMailNotification.<<registrationStart:beforeEnqueue|registrationSend>>', function ($registration, &$template) use ($program, $mails) {
            if (isset(Services\ProgramMails::REPLACES[$template]) && $program->includes($registration)) {
                $template = $mails->template($registration, Services\ProgramMails::REPLACES[$template]);
            }
        });
    }

    // No subsite dos Mestres, as telas sem título próprio ganham o título da aba.
    private static function nameTheTabs(Plugin $plugin): void
    {
        $program = $plugin->programOpportunities();

        App::i()->hook('mapasculturais.getTitle', function (&$title) use ($program) {
            /** @var \MapasCulturais\Theme $this */
            $controller = $this->controller ?? null;

            if (!Plugin::isTheme() || !$controller) {
                return;
            }

            $entity = $controller->id === 'registration' ? $controller->requestedEntity : null;
            $festivity = $entity instanceof Registration && $program->isFestivityOpportunity($entity->opportunity);

            if ($named = Services\PageTitles::of((string) $controller->id, (string) $controller->action, (array) $controller->data, $festivity)) {
                $title = $named;
            }
        });
    }

    // Aplica o vocabulário do programa no subsite dos Mestres, em app.init:after.
    private static function speakOfCadastro(): void
    {
        $app = App::i();

        $app->hook('app.init:after', function () use ($app) {
            if (!Plugin::isTheme()) {
                return;
            }

            Services\ProgramVocabulary::apply(Services\ProgramVocabulary::FESTIVITY_PHRASES + Services\ProgramVocabulary::LOGIN_PHRASES);

            if (Services\ProgramVocabulary::appliesTo($app->user)) {
                Services\ProgramVocabulary::apply();
            }
        });
    }
}
