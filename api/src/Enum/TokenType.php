<?php

namespace App\Enum;

enum TokenType: string
{
    case VERIFICATION = 'VERIFICATION';
    case RECOVERY = 'RECOVERY';
    case INVITATION = 'INVITATION';
}
