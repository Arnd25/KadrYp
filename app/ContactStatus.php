<?php

namespace App;

enum ContactStatus : string
{
    case New = 'New';
    case inProgress = 'in-progress';
    case Complete = 'Complete';
}
