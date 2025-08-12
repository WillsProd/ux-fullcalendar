<?php

namespace WillsProd\UX\FullCalendar\Model;

class Calendar
{
    private ?string $id;

    private ?array $options = [];
    
    private ?array $eventActions = [];

    private ?array $attributes = [];

    private ?array $enabledPlugins = [];

    private const DEFAULT_PLUGINS = ['dayGrid', 'timeGrid', 'interaction'];

    public function __construct(?string $id = null)
    {
        $this->id = $id;
        $this->enabledPlugins = self::DEFAULT_PLUGINS;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getDataController(): ?string
    {
        return $this->attributes['data-controller'] ?? null;
    }

    /**
     * Get the value of options
     */ 
    public function getOptions()
    {
        return $this->options;
    }

    
    public function setOptions($options)
    {
        $this->options = $options;

        return $this;
    }

    public function getAttributes()
    {
        return $this->attributes;
    }

    public function setAttributes($attributes)
    {
        $this->attributes = $attributes;

        return $this;
    }

    public function getEventActions()
    {
        return $this->eventActions;
    }

    public function setEventActions($eventActions)
    {
        $this->eventActions = $eventActions;

        return $this;
    }

    /**
     * Get the value of enabledPlugins
     */ 
    public function getEnabledPlugins()
    {
        return $this->enabledPlugins;
    }

    /**
     * Set the value of enabledPlugins
     *
     * @return  self
     */ 
    public function setEnabledPlugins($enabledPlugins)
    {
        $this->enabledPlugins = $enabledPlugins;

        return $this;
    }

    public function addPlugin(string $plugin): self
    {
        if (!in_array($plugin, $this->enabledPlugins, true)) {
            $this->enabledPlugins[] = $plugin;
        }
        return $this;
    }

    public function removePlugin(string $plugin): self
    {
        $this->enabledPlugins = array_values(
            array_filter($this->enabledPlugins, fn($p) => $p !== $plugin)
        );
        return $this;
    }

    public function hasPlugin(string $plugin): bool
    {
        return in_array($plugin, $this->enabledPlugins, true);
    }

    public static function getDefaultPlugins(): array
    {
        return self::DEFAULT_PLUGINS;
    }
}