<?php

namespace WillsProd\UX\FullCalendar\DependencyInjection;

use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use WillsProd\UX\FullCalendar\Builder\CalendarBuilder;
use WillsProd\UX\FullCalendar\Builder\CalendarBuilderInterface;
use WillsProd\UX\FullCalendar\Twig\CalendarExtension;

class FullCalendarExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container)
    {
        $container
            ->setDefinition('fullcalendar.builder', new Definition(CalendarBuilder::class))
            ->setPublic(false)
        ;

        $container
            ->setAlias(CalendarBuilderInterface::class, 'fullcalendar.builder')
            ->setPublic(false)
        ;

        $container
            ->setDefinition('fullcalendar.twig_extension', new Definition(CalendarExtension::class))
            ->addArgument(new Reference('stimulus.helper'))
            ->addTag('twig.extension')
            ->setPublic(false)
        ;
    }

    public function prepend(ContainerBuilder $container)
    {
        if (!$this->isAssetMapperAvailable($container)) {
            return;
        }

        $container->prependExtensionConfig('framework', [
            'asset_mapper' => [
                'paths' => [
                    __DIR__.'/../../assets/dist' => '@willsprod/ux-fullcalendar',
                ],
            ],
        ]);
    }

    private function isAssetMapperAvailable(ContainerBuilder $container): bool
    {
        if (!interface_exists(AssetMapperInterface::class)) {
            return false;
        }

        $bundlesMetadata = $container->getParameter('kernel.bundles_metadata');
        if (!isset($bundlesMetadata['FrameworkBundle'])) {
            return false;
        }

        return is_file($bundlesMetadata['FrameworkBundle']['path'].'/Resources/config/asset_mapper.php');
    }
}
