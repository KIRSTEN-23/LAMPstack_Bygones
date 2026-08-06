<?php

namespace App\Enums;

enum Role: string
{
    case ADMIN = 'admin';

    case LEAD = 'lead';

    case COACH = 'coach';

    case COLLEAGUE = 'colleague';

    case APPRENTICE = 'apprentice';
}