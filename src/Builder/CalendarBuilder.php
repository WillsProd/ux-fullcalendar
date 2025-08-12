<?php

namespace WillsProd\UX\FullCalendar\Builder;

use WillsProd\UX\FullCalendar\Model\Calendar;

class CalendarBuilder implements CalendarBuilderInterface
{
    public function createCalendar(?string $id = null): Calendar
    {
        return new Calendar($id);
    }
}