<?php

namespace WillsProd\UX\FullCalendar\Twig;

use Symfony\UX\StimulusBundle\Helper\StimulusHelper;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use WillsProd\UX\FullCalendar\Model\Calendar;

class CalendarExtension extends AbstractExtension
{
    public function __construct(
        private StimulusHelper $stimulus
    ) {}

    public function getFunctions(): array
    {
        return [
            new TwigFunction('render_calendar', [$this, 'renderCalendar'], ['is_safe' => ['html']])
        ];
    }

    public function renderCalendar(Calendar $calendar, array $attributes = []): string
    {
        $calendar->setAttributes(array_merge($calendar->getAttributes(), $attributes));

        $controllers = [];
        if ($calendar->getDataController()) {
            $controllers[$calendar->getDataController()] = [];
        }

        $validatedPlugins = $this->validatePlugins($calendar->getEnabledPlugins());

        $controllers['@willsprod/ux-fullcalendar/calendar'] = [
            'options' => $calendar->getOptions(),
            'eventActions' => $calendar->getEventActions(),
            'enabledPlugins' => $calendar->getEnabledPlugins()
        ];

        $stimulusAttributes = $this->stimulus->createStimulusAttributes();
        foreach ($controllers as $name => $controllerValues) {
            $stimulusAttributes->addController($name, $controllerValues);
        }

        foreach ($calendar->getAttributes() as $name => $value) {
            if ('data-controller' === $name) {
                continue;
            }

            if (true === $value) {
                $stimulusAttributes->addAttribute($name, $name);
            } elseif (false !== $value) {
                $stimulusAttributes->addAttribute($name, $value);
            }
        }

        return \sprintf('<div id="%s" %s></div>', $calendar->getId(), $stimulusAttributes);
    }

    private function validatePlugins(array $plugins): array
    {
        $supportedPlugins = ['dayGrid', 'timeGrid', 'interaction', 'list', 'rrule'];
        
        $validPlugins = array_filter($plugins, function($plugin) use ($supportedPlugins) {
            return in_array($plugin, $supportedPlugins, true);
        });

        return array_values($validPlugins);
    }
}
