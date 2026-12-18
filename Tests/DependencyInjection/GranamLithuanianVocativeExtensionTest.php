<?php
namespace MauticPlugin\GranamLithuanianVocativeBundle\Tests\DependencyInjection;

use Mautic\CoreBundle\Event\TokenReplacementEvent;
use Mautic\CoreBundle\Helper\CoreParametersHelper;
use Mautic\DynamicContentBundle\DynamicContentEvents;
use Mautic\EmailBundle\EmailEvents;
use Mautic\EmailBundle\Event\EmailSendEvent;
use MauticPlugin\GranamLithuanianVocativeBundle\GranamLithuanianVocativeBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\EventDispatcher\DependencyInjection\RegisterListenersPass;
use Symfony\Component\EventDispatcher\EventDispatcher;

class GranamLithuanianVocativeExtensionTest extends TestCase
{
    /**
     * @test
     */
    public function Bundle_converts_names_in_mautic_events(): void
    {
        $dispatcher = $this->createContainer()->get('event_dispatcher');
        self::assertInstanceOf(EventDispatcher::class, $dispatcher);

        $dynamicContent = new TokenReplacementEvent('Labas, [Jonas|vocative]! [Eglė|vocative_lt(Gerbiamas ponas,Gerbiama ponia)]');
        $dispatcher->dispatch($dynamicContent, DynamicContentEvents::TOKEN_REPLACEMENT);
        self::assertSame('Labas, Jonai! Gerbiama ponia', $dynamicContent->getContent());

        $email = new EmailSendEvent(null, ['content' => 'Labas, [Egl&#279;|vocative]!']);
        $dispatcher->dispatch($email, EmailEvents::EMAIL_ON_SEND);
        self::assertSame('Labas, Egle!', $email->getContent(true));
    }

    private function createContainer(): ContainerBuilder
    {
        $extension = (new GranamLithuanianVocativeBundle())->getContainerExtension();
        self::assertNotNull($extension, 'Mautic would not find the services');
        $container = new ContainerBuilder();
        $container->register('event_dispatcher', EventDispatcher::class)->setPublic(true);
        $container->register('mautic.helper.core_parameters', CoreParametersHelper::class)->setSynthetic(true);
        $container->addCompilerPass(new RegisterListenersPass());
        $container->registerExtension($extension);
        $container->loadFromExtension($extension->getAlias());
        $container->compile();
        $container->set('mautic.helper.core_parameters', $this->createMock(CoreParametersHelper::class));

        return $container;
    }
}
