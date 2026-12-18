<?php
namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use MauticPlugin\GranamLithuanianVocativeBundle\Core\DependencyInjection\VocativeServices;
use MauticPlugin\GranamLithuanianVocativeBundle\LithuanianLanguage;

// Without this file Mautic makes a service of every class of the plugin, even of those that are none, and fails.
return static function (ContainerConfigurator $configurator): void {
    VocativeServices::register($configurator, 'lt', LithuanianLanguage::class);
};
