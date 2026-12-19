<?php

namespace App\Enums;

enum TaskPriority: string
{
    case Rendah = 'low';
    case Sedang = 'medium';
    case Tinggi = 'high';

    public function label(): string
    {
        return match ($this) {
            self::Rendah => 'Rendah',
            self::Sedang => 'Sedang',
            self::Tinggi => 'Tinggi',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Rendah => 'bg-slate-100 text-slate-700 dark:bg-slate-700/60 dark:text-slate-300',
            self::Sedang => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
            self::Tinggi => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
        };
    }
}