<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialService
{
    private const PRIVATE_DISK = 'local';

    /**
     * Ambil daftar materi milik pengguna dengan pencarian, filter, dan sorting.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $courseId = $filters['course_id'] ?? '';
        $type = $filters['type'] ?? '';
        $category = $filters['category'] ?? '';
        $sort = $filters['sort'] ?? 'latest';

        $query = Material::ownedBy($user)
            ->with('course:id,name,code,icon_emoji')
            ->when($courseId !== '', fn ($q) => $q->where('course_id', (int) $courseId))
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->when($category !== '', fn ($q) => $q->where('material_category', $category))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('tags', 'like', "%{$search}%")
                        ->orWhere('original_filename', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_pinned');

        return match ($sort) {
            'oldest' => $query->oldest('created_at')->paginate(12)->withQueryString(),
            'alpha' => $query->orderBy('title')->paginate(12)->withQueryString(),
            default => $query->latest('created_at')->paginate(12)->withQueryString(),
        };
    }

    /**
     * Ringkasan statistik materi pengguna.
     *
     * @return array<string, int>
     */
    public function getStatsForUser(User $user): array
    {
        $base = Material::ownedBy($user);

        return [
            'total' => (clone $base)->count(),
            'files' => (clone $base)->where('type', 'file')->count(),
            'links' => (clone $base)->where('type', 'link')->count(),
            'pinned' => (clone $base)->where('is_pinned', true)->count(),
        ];
    }

    public function getUserCourses(User $user): Collection
    {
        return Course::ownedBy($user)
            ->where('is_archived', false)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'icon_emoji']);
    }

    /**
     * Simpan materi baru (file privat atau tautan eksternal).
     *
     * @param  array<string, mixed>  $data
     */
    public function createForUser(User $user, array $data, ?UploadedFile $file = null): Material
    {
        return DB::transaction(function () use ($user, $data, $file) {
            $attributes = [
                'user_id' => $user->id,
                'course_id' => $data['course_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'type' => $data['type'],
                'material_category' => $data['material_category'],
                'tags' => $data['tags'] ?? null,
                'is_pinned' => false,
            ];

            if ($data['type'] === 'file' && $file) {
                $stored = $this->storePrivateFile($user->id, $file);
                $attributes = array_merge($attributes, $stored, ['external_url' => null]);
            } else {
                $attributes['external_url'] = $data['external_url'] ?? null;
                $attributes['storage_disk'] = self::PRIVATE_DISK;
            }

            return Material::create($attributes);
        });
    }

    /**
     * Perbarui informasi materi dan tangani penggantian/penghapusan file lama dengan aman.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateMaterial(Material $material, array $data, ?UploadedFile $file = null): Material
    {
        return DB::transaction(function () use ($material, $data, $file) {
            $attributes = [
                'course_id' => $data['course_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'type' => $data['type'],
                'material_category' => $data['material_category'],
                'tags' => $data['tags'] ?? null,
            ];

            if ($data['type'] === 'link') {
                $this->deletePhysicalFile($material);
                $attributes = array_merge($attributes, [
                    'external_url' => $data['external_url'] ?? null,
                    'original_filename' => null,
                    'file_path' => null,
                    'mime_type' => null,
                    'file_size_bytes' => null,
                ]);
            } elseif ($file) {
                $this->deletePhysicalFile($material);
                $stored = $this->storePrivateFile($material->user_id, $file);
                $attributes = array_merge($attributes, $stored, ['external_url' => null]);
            } else {
                $attributes['external_url'] = null;
            }

            $material->update($attributes);

            return $material->refresh();
        });
    }

    public function togglePin(Material $material): Material
    {
        $material->update(['is_pinned' => ! $material->is_pinned]);

        return $material->refresh();
    }

    public function deleteMaterial(Material $material): void
    {
        DB::transaction(function () use ($material) {
            $this->deletePhysicalFile($material);
            $material->delete();
        });
    }

    /**
     * Sajikan download aman melalui streaming privat dengan header nosniff.
     */
    public function downloadResponse(Material $material): StreamedResponse
    {
        $path = $this->assertSafeOwnedPath($material);
        $disk = $material->storage_disk ?: self::PRIVATE_DISK;
        $filename = $material->original_filename ?: basename($path);

        return Storage::disk($disk)->download($path, $filename, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Sajikan preview aman untuk PDF dan gambar milik pengguna.
     */
    public function previewResponse(Material $material): StreamedResponse
    {
        $path = $this->assertSafeOwnedPath($material);
        $disk = $material->storage_disk ?: self::PRIVATE_DISK;
        $mime = $material->mime_type ?: 'application/octet-stream';

        return Storage::disk($disk)->response($path, $material->original_filename ?: basename($path), [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function isPreviewable(Material $material): bool
    {
        if ($material->type !== 'file' || ! $material->mime_type) {
            return false;
        }

        return in_array($material->mime_type, [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'text/plain',
        ], true);
    }

    public function formatFileSize(?int $bytes): string
    {
        if (! $bytes || $bytes <= 0) {
            return '-';
        }
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        if ($bytes < 1048576) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return number_format($bytes / 1048576, 2) . ' MB';
    }

    /**
     * @return array<string, mixed>
     */
    private function storePrivateFile(int $userId, UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $uuidFilename = Str::uuid()->toString() . '.' . $extension;
        $directory = "materials/{$userId}";
        $path = Storage::disk(self::PRIVATE_DISK)->putFileAs($directory, $file, $uuidFilename);

        return [
            'original_filename' => $file->getClientOriginalName(),
            'storage_disk' => self::PRIVATE_DISK,
            'file_path' => $path,
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'file_size_bytes' => $file->getSize(),
        ];
    }

    private function deletePhysicalFile(Material $material): void
    {
        if ($material->type !== 'file' || empty($material->file_path)) {
            return;
        }

        $expectedPrefix = "materials/{$material->user_id}/";
        if (! str_starts_with($material->file_path, $expectedPrefix) || str_contains($material->file_path, '..')) {
            return;
        }

        $disk = $material->storage_disk ?: self::PRIVATE_DISK;
        if (Storage::disk($disk)->exists($material->file_path)) {
            Storage::disk($disk)->delete($material->file_path);
        }
    }

    private function assertSafeOwnedPath(Material $material): string
    {
        abort_if($material->type !== 'file' || empty($material->file_path), 404);

        $expectedPrefix = "materials/{$material->user_id}/";
        abort_if(! str_starts_with($material->file_path, $expectedPrefix) || str_contains($material->file_path, '..'), 403);

        $disk = $material->storage_disk ?: self::PRIVATE_DISK;
        abort_unless(Storage::disk($disk)->exists($material->file_path), 404);

        return $material->file_path;
    }
}
