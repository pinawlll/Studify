<?php

return [
    'blank' => [
        'label' => 'Halaman Kosong',
        'icon' => '📝',
        'description' => 'Mulai menulis catatan bebas dari awal.',
        'default_title' => '',
        'content' => '',
    ],
    'lecture' => [
        'label' => 'Catatan Pertemuan Kuliah',
        'icon' => '📖',
        'description' => 'Struktur rapi untuk mencatat materi kelas.',
        'default_title' => 'Catatan Pertemuan',
        'content' => "## Tujuan Pembelajaran\n- \n\n## Poin Materi Utama\n- \n\n## Istilah & Konsep Penting\n> [!NOTE] Catat definisi atau poin kunci di sini.\n\n## Pertanyaan & Tindak Lanjut\n- [ ] Review kembali catatan setelah kelas\n",
    ],
    'exam_prep' => [
        'label' => 'Ringkasan Persiapan Ujian',
        'icon' => '🎯',
        'description' => 'Rangkuman topik, rumus kunci, dan checklist latihan.',
        'default_title' => 'Ringkasan Persiapan Ujian',
        'content' => "## Cakupan Materi Ujian\n- \n\n## Konsep & Rumus Kunci\n- \n\n## Checklist Latihan Soal\n- [ ] Baca ulang slide pertemuan 1–4\n- [ ] Kerjakan latihan soal\n",
    ],
    'group_task' => [
        'label' => 'Catatan Tugas Kelompok',
        'icon' => '👥',
        'description' => 'Daftar anggota, pembagian tugas, dan notulensi rapat.',
        'default_title' => 'Catatan Tugas Kelompok',
        'content' => "## Anggota Kelompok\n1. \n\n## Pembagian Tugas\n- [ ] \n\n## Tautan & Referensi\n- \n\n## Catatan Rapat\n> \n",
    ],
];
