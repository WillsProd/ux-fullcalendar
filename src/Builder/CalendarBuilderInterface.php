<?php

namespace WillsProd\UX\FullCalendar\Builder;

use WillsProd\UX\FullCalendar\Model\Calendar;

interface CalendarBuilderInterface
{
    public function createCalendar(?string $id = null) : Calendar;
}