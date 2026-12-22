<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'Belum Dikerjakan',
            self::InProgress => 'Sedang Dikerjakan',
            self::Done => 'Selesai',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Todo => 'bg-slate-100 text-slate-700 dark:bg-slate-700/60 dark:text-slate-300',
            self::InProgress => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
            self::Done => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
        };
    }
}