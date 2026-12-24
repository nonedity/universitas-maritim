<?php

namespace App\Enums;

enum ShipScheduleStatus: string
{
    case Scheduled = 'scheduled';
    case Sailing = 'sailing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
