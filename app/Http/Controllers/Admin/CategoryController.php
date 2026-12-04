<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::ordered()->get();

        // Usage decides whether a category can be removed or only switched off.
        $campaignCounts = Campaign::selectRaw('craft, COUNT(*) as total')
            ->groupBy('craft')
            ->pluck('total', 'craft');

        $creatorCounts = User::where('role', 'creator')
            ->selectRaw('craft, COUNT(*) as total')
            ->groupBy('craft')
            ->pluck('total', 'craft');

        return view('pages.admin.categories', compact('categories', 'campaignCounts', 'creatorCounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:16',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $base = Str::slug($request->name) ?: 'craft';
        $slug = $base;
        $suffix = 2;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'icon' => $request->icon,
            'description' => $request->description,
            'is_active' => true,
            'sort_order' => (int) ($request->sort_order ?? (Category::max('sort_order') + 1)),
        ]);

        return back()->with('success', "Category {$request->name} added.");
    }

    public function toggle(Category $category)
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', "Category {$category->name} " . ($category->is_active ? 'is now visible.' : 'is now hidden.'));
    }

    public function destroy(Category $category)
    {
        // Deleting a category that campaigns or creators still point at would
        // orphan their craft, so those can only be hidden.
        $inUse = Campaign::where('craft', $category->slug)->exists()
            || User::where('craft', $category->slug)->exists();

        if ($inUse) {
            return back()->withErrors([
                'category' => "{$category->name} is used by existing kaam or creators — hide it instead of deleting.",
            ]);
        }

        $category->delete();

        return back()->with('success', "Category {$category->name} deleted.");
    }
}
