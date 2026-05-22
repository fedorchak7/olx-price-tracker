<?php

declare(strict_types=1);

namespace App\Enums;

enum SubscriptionResult
{
    case Created;
    case AlreadyConfirmed;
    case ResentConfirmation;

    public function httpStatus(): int
    {
        return $this === self::Created ? 201 : 200;
    }

    public function message(): string
    {
        return match ($this) {
            self::Created => 'Subscription created. Please check your email to confirm.',
            self::AlreadyConfirmed => 'You are already subscribed to this listing.',
            self::ResentConfirmation => 'Confirmation email has been resent.',
        };
    }
}
