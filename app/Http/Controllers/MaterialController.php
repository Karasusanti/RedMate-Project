<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialAttachment;
use App\Models\ReadingProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $materials = Material::roots()
            ->with([
                'children:id,parent_id,title,sort_order',
                'attachments:id,material_id,file_type,file_path,description',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('material_code', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->get(['id', 'parent_id', 'material_code', 'title', 'content', 'sort_order']);

        $completedSubIds = [];

        if ($request->user()?->isMurid()) {
            $completedSubIds = ReadingProgress::where('user_id', $request->user()->id)
                ->where('status', 'completed')
                ->pluck('material_id')
                ->all();
        }

        return view('materi.index', [
            'materis' => $materials,
            'completedSubIds' => $completedSubIds,
            'search' => $search,
        ]);

        //  return view('materi.index', compact([
        //     'materis',
        //     'completedSubIds',
        //     'search'
        // ]));
    }

    public function show(Request $request, Material $material): View
    {
        if ($material->parent_id !== null) {
            $material = $material->parent ?? $material;
        }

        $material->load(['children', 'attachments', 'competencies']);
        $completedSubIds = [];

        if ($request->user()?->isMurid()) {
            $completedSubIds = ReadingProgress::where('user_id', $request->user()->id)
                ->where('status', 'completed')
                ->pluck('material_id')
                ->all();
        }

        return view('materi.show', [
            'materi' => $material,
            'completedSubIds' => $completedSubIds,
        ]);
    }

    public function toggleProgress(Request $request, Material $subMaterial): RedirectResponse
    {
        $user = $request->user();
        $existing = ReadingProgress::where('user_id', $user->id)
            ->where('material_id', $subMaterial->id)
            ->first();

        if ($existing && $existing->status === 'completed') {
            $existing->update(['status' => 'in_progress', 'completed_at' => null]);
            $msg = 'Status bab diubah ke sedang dibaca.';
        } else {
            ReadingProgress::updateOrCreate(
                ['user_id' => $user->id, 'material_id' => $subMaterial->id],
                ['status' => 'completed', 'completed_at' => now()]
            );
            $msg = 'Bab ditandai selesai dibaca.';
        }

        return back()->with('success', $msg);
    }

    public function manage(): View
    {
        $materials = Material::roots()->withCount(['children', 'attachments'])->orderBy('sort_order')->get();
        $trashedMaterials = Material::onlyTrashed()->roots()->orderBy('sort_order')->get();

        return view('pelatih.materi.index', [
            'materis' => $materials,
            'trashedMateris' => $trashedMaterials,
        ]);
    }

    public function create(): View
    {
        $nextSortOrder = (Material::roots()->max('sort_order') ?? 0) + 1;

        return view('pelatih.materi.create', compact('nextSortOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'material_code' => ['required', 'string', 'max:50', 'unique:ms_materials,material_code'],
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $material = Material::create([
            ...$validated,
            'parent_id' => null,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('coach.materials.edit', $material)->with('success', 'Materi baru berhasil disimpan.');
    }

    public function edit(Material $material): View
    {
        $material->load(['children', 'attachments']);

        return view('pelatih.materi.edit', ['materi' => $material]);
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $validated = $request->validate([
            'material_code' => ['required', 'string', 'max:50', "unique:ms_materials,material_code,{$material->id},id"],
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $material->update($validated);

        return back()->with('success', 'Perubahan materi berhasil disimpan.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();

        return redirect()->route('coach.materials.index')->with('success', 'Materi berhasil dihapus (dapat dipulihkan).');
    }

    public function restore(int $id): RedirectResponse
    {
        $material = Material::onlyTrashed()->findOrFail($id);
        $material->restore();

        return redirect()->route('coach.materials.index')->with('success', 'Materi berhasil dipulihkan.');
    }

    public function storeSubMaterial(Request $request, Material $material): RedirectResponse
    {
        $validated = $request->validate([
            'material_code' => ['nullable', 'string', 'max:50', 'unique:ms_materials,material_code'],
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $material->children()->create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Sub-materi berhasil ditambahkan.');
    }

    public function destroySubMaterial(Material $subMaterial): RedirectResponse
    {
        $subMaterial->delete();

        return back()->with('success', 'Sub-materi dihapus.');
    }

    public function storeAttachment(Request $request, Material $material): RedirectResponse
    {
        $validated = $request->validate([
            'file_type' => ['required', 'in:pdf,image,video,document,link'],
            'file_path' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $material->attachments()->create($validated);

        return back()->with('success', 'Lampiran berhasil ditambahkan.');
    }

    public function destroyAttachment(MaterialAttachment $attachment): RedirectResponse
    {
        $attachment->delete();

        return back()->with('success', 'Lampiran dihapus.');
    }
}
