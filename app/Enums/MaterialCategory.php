<?php

namespace App\Enums;

enum MaterialCategory: string
{
    case Slide = 'slide';
    case Modul = 'modul';
    case Jurnal = 'jurnal';
    case Video = 'video';
    case Referensi = 'referensi';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Slide => 'Slide',
            self::Modul => 'Modul',
            self::Jurnal => 'Jurnal',
            self::Video => 'Video',
            self::Referensi => 'Referensi',
            self::Lainnya => 'Lainnya',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Slide => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
            self::Modul => 'bg-[#efe8dd] text-[#25344F] dark:bg-[#35496b] dark:text-[#D5B893]',
            self::Jurnal => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300',
            self::Video => 'bg-pink-100 text-pink-700 dark:bg-pink-900/40 dark:text-pink-300',
            self::Referensi => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
            self::Lainnya => 'bg-slate-100 text-slate-700 dark:bg-slate-700/60 dark:text-slate-300',
        };
    }
}