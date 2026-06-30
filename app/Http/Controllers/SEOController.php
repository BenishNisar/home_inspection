<?php

namespace App\Http\Controllers;

use App\Models\SEOSetting;
use Illuminate\Http\Request;

class SEOController extends Controller
{
    // Show all pages and sections
    public function index() {
        // Use paginate instead of get() to support Blade pagination
        $seoSettings = SEOSetting::orderBy('id', 'asc')
                        ->orderBy('section_name')
                        ->paginate(15); // 15 items per page
        return view('Dashboard.admin.seo-settings.index', compact('seoSettings'));
    }

    // Show form to create a new page or section
    public function create() {
        return view('Dashboard.admin.seo-settings.create');
    }

    // Store new SEO page/section
    public function store(Request $request) {
        $request->validate([
            'page_name' => 'required|string',
            'page_slug' => 'required|string',
            'meta_title' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        SEOSetting::create($request->all());
        return redirect()->route('Dashboard.admin.seo-settings.index')->with('success', 'New SEO page added successfully!');
    }

    // Show form to edit a single page/section
    public function edit($id) {
        $item = SEOSetting::findOrFail($id);
        $seoSettings = SEOSetting::orderBy('page_name')->paginate(15); // use paginate
        return view('Dashboard.admin.seo-settings.edit', compact('item', 'seoSettings'));
    }

    // Update single page/section
    public function update(Request $request, $id) {
        $item = SEOSetting::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('Dashboard.admin.seo-settings.index')->with('success', 'SEO updated successfully!');
    }

    // Bulk update all pages/sections
    public function bulkUpdate(Request $request) {
        foreach ($request->titles as $id => $title) {
            $item = SEOSetting::find($id);
            if ($item) {
                $item->update([
                    'page_slug' => $request->slugs[$id] ?? $item->page_slug,
                    'meta_title' => $title,
                    'meta_keywords' => $request->keywords[$id] ?? $item->meta_keywords,
                    'meta_description' => $request->descriptions[$id] ?? $item->meta_description,
                    'canonical_url' => $request->canonicallinks[$id] ?? $item->canonical_url,
                    'is_indexed' => isset($request->indexed[$id]) ? 1 : 0
                ]);
            }
        }
        return redirect()->route('Dashboard.admin.seo-settings.index')->with('success', 'All SEO settings updated successfully!');
    }
}
