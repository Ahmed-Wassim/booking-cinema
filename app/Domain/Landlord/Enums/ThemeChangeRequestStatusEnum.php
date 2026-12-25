<?php

namespace App\Domain\Landlord\Enums;

enum ThemeChangeRequestStatusEnum: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';
}
