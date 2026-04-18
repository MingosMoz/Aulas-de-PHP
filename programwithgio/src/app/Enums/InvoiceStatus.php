<?php

namespace App\Enums;

enum InvoiceStatus: int
{
    case Pending = 0;
    case Paid    = 1;
    case Void    = 2;
    case Failed  = 3;
    case Sent    = 4;

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Paid    => 'Paid',
            self::Void    => 'Void',
            self::Failed  => 'Failed',
            self::Sent    => 'Sent',
        };
    }
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'orange',
            self::Paid    => 'green',
            self::Void    => 'gray',
            self::Failed  => 'red',
            self::Sent    => 'yellow',
        };
    }

    public static function all(): array
    {
        return [
            self::Pending,
            self::Paid,
            self::Void,
            self::Failed,
            self::Sent,
        ];
    }
}