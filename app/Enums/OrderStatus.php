<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case PendingWhatsApp = 'pending_whatsapp';
    case New = 'Nuevo';
    case Preparing = 'En preparación';
    case Ready = 'Listo';
    case Delivered = 'Entregado';
    case Cancelled = 'Cancelado';

    public function label(): string
    {
        return match ($this) {
            self::PendingWhatsApp => 'Nuevo (WhatsApp)',
            self::New => 'Nuevo',
            self::Preparing => 'En preparación',
            self::Ready => 'Listo',
            self::Delivered => 'Entregado',
            self::Cancelled => 'Cancelado',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        $map = [];
        foreach (self::cases() as $case) {
            $map[$case->value] = $case->label();
        }

        return $map;
    }
}
