<?php

namespace App\Enums;

enum StudyPlanStatus: string
{
    case NotStarted = 'not_started';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::NotStarted => 'Belum Dimulai',
            self::InProgress => 'Sedang Berlangsung',
            self::Completed => 'Selesai',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::NotStarted => 'bg-bg-surface-hover text-[#25344F] dark:bg-[#324052] dark:text-[#C7CED8]',
            self::InProgress => 'bg-[#f5ede3] text-[#6F4D38] border border-[#D5B893]/80 dark:bg-[#493729]/60 dark:text-[#D5B893] dark:border-[#D5B893]/40',
            self::Completed => 'bg-emerald-50 text-[#2f5e4e] border border-emerald-200/70 dark:bg-emerald-950/40 dark:text-[#8ec5ad] dark:border-emerald-800/50',
        };
    }
}
