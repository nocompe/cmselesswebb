<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\Page;
use App\Models\Section;
use Illuminate\Http\Request;

class PageController extends AdminController
{
    public function index()
    {
        $pages = Page::with(['creator', 'sections'])
            ->orderBy('order')
            ->paginate(15);

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:pages'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $page = Page::create([
            ...$validated,
            'created_by' => auth()->id(),
        ]);

        ActivityLog::logCreate($page, "Creó la página {$page->title}");

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Página creada correctamente. Ahora puedes agregar secciones.');
    }

    public function edit(Page $page)
    {
        $page->load('sections');
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', "unique:pages,slug,{$page->id}"],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $oldValues = $page->toArray();

        $page->update([
            ...$validated,
            'updated_by' => auth()->id(),
        ]);

        ActivityLog::logUpdate($page, $oldValues, "Actualizó la página {$page->title}");

        return back()->with('success', 'Página actualizada correctamente.');
    }

    public function destroy(Page $page)
    {
        ActivityLog::logDelete($page, "Eliminó la página {$page->title}");
        
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Página eliminada correctamente.');
    }

    // Gestión de secciones
    public function storeSection(Request $request, Page $page)
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:100', "unique:sections,identifier,NULL,id,page_id,{$page->id}"],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:text,html,image,video,json'],
            'content' => ['nullable'],
            'order' => ['integer'],
        ]);

        $section = $page->sections()->create([
            ...$validated,
            'updated_by' => auth()->id(),
        ]);

        ActivityLog::logCreate($section, "Agregó la sección {$section->name} a la página {$page->title}");

        return back()->with('success', 'Sección agregada correctamente.');
    }

    public function updateSection(Request $request, Page $page, Section $section)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'content' => ['nullable'],
            'is_active' => ['boolean'],
            'order' => ['integer'],
        ]);

        $oldValues = $section->toArray();

        $section->update([
            ...$validated,
            'updated_by' => auth()->id(),
        ]);

        ActivityLog::logUpdate($section, $oldValues, "Actualizó la sección {$section->name} de la página {$page->title}");

        return back()->with('success', 'Sección actualizada correctamente.');
    }

    public function destroySection(Page $page, Section $section)
    {
        ActivityLog::logDelete($section, "Eliminó la sección {$section->name} de la página {$page->title}");
        
        $section->delete();

        return back()->with('success', 'Sección eliminada correctamente.');
    }

    public function reorderSections(Request $request, Page $page)
    {
        $validated = $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.id' => ['required', 'exists:sections,id'],
            'sections.*.order' => ['required', 'integer'],
        ]);

        foreach ($validated['sections'] as $item) {
            Section::where('id', $item['id'])
                ->where('page_id', $page->id)
                ->update(['order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}
