<?php

namespace App;

enum UserRoles : string
{
    case User = 'User';
    case Admin = 'Admin';
    case Photographer = 'Photographer';
}
