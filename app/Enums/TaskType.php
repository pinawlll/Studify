<?php

namespace App\Enums;

enum TaskType: string
{
    case Individu = 'individu';
    case Kelompok = 'kelompok';

    public function label(): string
    {
        return match ($this) {
            self::Individu => 'Individu',
            self::Kelompok => 'Kelompok',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Individu => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
            self::Kelompok => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
        };
    }
}