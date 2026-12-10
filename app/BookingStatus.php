<?php

namespace App;

enum BookingStatus : string
{
    case New = 'New';
    case inProgress = 'in-progress';
    case Complete = 'Complete';
}
