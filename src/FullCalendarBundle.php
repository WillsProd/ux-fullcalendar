<?php

namespace WillsProd\UX\FullCalendar;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class FullCalendarBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}