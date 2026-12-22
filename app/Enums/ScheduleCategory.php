<?php

namespace App\Enums;

enum ScheduleCategory: string
{
    case Kuliah = 'kuliah';
    case Ujian = 'ujian';
    case Proyek = 'proyek';
    case KegiatanKemahasiswaan = 'kegiatan_kemahasiswaan';

    public function label(): string
    {
        return match ($this) {
            self::Kuliah => 'Kuliah',
            self::Ujian => 'Ujian',
            self::Proyek => 'Proyek',
            self::KegiatanKemahasiswaan => 'Kegiatan Kemahasiswaan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Kuliah => 'bg-[#efe8dd] text-[#25344F] dark:bg-[#35496b] dark:text-[#D5B893]',
            self::Ujian => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
            self::Proyek => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
            self::KegiatanKemahasiswaan => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
        };
    }
}