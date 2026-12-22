<?php

namespace App\Http\Controllers;

use App\Enums\MaterialCategory;
use App\Http\Requests\Material\StoreMaterialRequest;
use App\Http\Requests\Material\UpdateMaterialRequest;
use App\Models\Material;
use App\Services\MaterialService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialController extends Controller
{
    public function __construct(private readonly MaterialService $materialService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Material::class);

        $user = $request->user();
        $filters = [
            'search' => $request->query('search', ''),
            'course_id' => $request->query('course_id', ''),
            'type' => $request->query('type', ''),
            'category' => $request->query('category', ''),
            'sort' => $request->query('sort', 'latest'),
        ];

        return view('materials.index', [
            'materials' => $this->materialService->listForUser($user, $filters),
            'stats' => $this->materialService->getStatsForUser($user),
            'courses' => $this->materialService->getUserCourses($user),
            'categories' => MaterialCategory::cases(),
            'filters' => $filters,
            'viewMode' => $request->query('view', 'gallery') === 'list' ? 'list' : 'gallery',
            'materialService' => $this->materialService,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Material::class);

        return view('materials.create', [
            'courses' => $this->materialService->getUserCourses($request->user()),
            'categories' => MaterialCategory::cases(),
            'defaultCourseId' => $request->query('course_id'),
        ]);
    }

    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        $this->authorize('create', Material::class);

        $material = $this->materialService->createForUser(
            user: $request->user(),
            data: $request->validated(),
            file: $request->file('file')
        );

        return redirect()->route('materials.show', $material)
            ->with('success', 'Materi pembelajaran berhasil disimpan.');
    }

    public function show(Material $material): View
    {
        $this->authorize('view', $material);

        $material->load('course:id,name,code,icon_emoji');

        return view('materials.show', [
            'material' => $material,
            'isPreviewable' => $this->materialService->isPreviewable($material),
            'formattedSize' => $this->materialService->formatFileSize($material->file_size_bytes),
        ]);
    }

    public function edit(Request $request, Material $material): View
    {
        $this->authorize('update', $material);

        return view('materials.edit', [
            'material' => $material,
            'courses' => $this->materialService->getUserCourses($request->user()),
            'categories' => MaterialCategory::cases(),
        ]);
    }

    public function update(UpdateMaterialRequest $request, Material $material): RedirectResponse
    {
        $this->authorize('update', $material);

        $this->materialService->updateMaterial(
            material: $material,
            data: $request->validated(),
            file: $request->file('file')
        );

        return redirect()->route('materials.show', $material)
            ->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function togglePin(Material $material): RedirectResponse
    {
        $this->authorize('togglePin', $material);

        $updated = $this->materialService->togglePin($material);

        return back()->with('success', $updated->is_pinned ? 'Materi disematkan.' : 'Sematkan materi dilepas.');
    }

    public function download(Material $material): StreamedResponse
    {
        $this->authorize('download', $material);

        return $this->materialService->downloadResponse($material);
    }

    public function preview(Material $material): StreamedResponse
    {
        $this->authorize('view', $material);

        return $this->materialService->previewResponse($material);
    }

    public function destroy(Material $material): RedirectResponse
    {
        $this->authorize('delete', $material);

        $this->materialService->deleteMaterial($material);

        return redirect()->route('materials.index')
            ->with('success', 'Materi pembelajaran berhasil dihapus.');
    }
}
