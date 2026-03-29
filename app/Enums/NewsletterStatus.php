<?php

namespace App\Enums;

enum NewsletterStatus: string
{
    case DRAFT = 'draft';
    case SCHEDULED = 'scheduled';
    case SENDING = 'sending';
    case SENT = 'sent';
    case FAILED = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Brouillon',
            self::SCHEDULED => 'Programmé',
            self::SENDING => 'En cours',
            self::SENT => 'Envoyé',
            self::FAILED => 'Échoué',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300',
            self::SCHEDULED => 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
            self::SENDING => 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300',
            self::SENT => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300',
            self::FAILED => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        };
    }
}
