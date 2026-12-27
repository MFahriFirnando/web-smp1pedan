<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Navigation manager (PRD §8.4, §8.7): admins edit labels, order,
 * visibility, and internal/external destinations for the public menu and
 * footer. No more than 7 top-level items on desktop.
 */
class NavigationController extends Controller
{
    public function index(Request $request): View
    {
        $menuItems = MenuItem::query()
            ->topLevel()
            ->orderBy('position')
            ->with('children')
            ->get();

        return view('admin.navigation.index', [
            'menuItems' => $menuItems,
        ]);
    }

    public function store(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'url' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:menu_items,id'],
            'position' => ['nullable', 'integer', 'min:0'],
            'is_visible' => ['sometimes', 'boolean'],
            'target' => ['required', Rule::in(['_self', '_blank'])],
        ], [
            'label.required' => 'Label menu wajib diisi.',
            'url.required' => 'URL menu wajib diisi.',
        ]);

        $item = MenuItem::create($validated);

        $auditLogger->log('navigation.created', $item);

        return back()->with('success', 'Item menu ditambahkan.');
    }

    public function update(Request $request, MenuItem $menuItem, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'url' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:menu_items,id'],
            'position' => ['nullable', 'integer', 'min:0'],
            'is_visible' => ['sometimes', 'boolean'],
            'target' => ['required', Rule::in(['_self', '_blank'])],
        ]);

        $menuItem->update($validated);

        $auditLogger->log('navigation.updated', $menuItem);

        return back()->with('success', 'Item menu diperbarui.');
    }

    public function destroy(MenuItem $menuItem, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorize('delete', $menuItem);

        $menuItem->delete();

        $auditLogger->log('navigation.deleted', $menuItem);

        return back()->with('success', 'Item menu dihapus.');
    }
}
