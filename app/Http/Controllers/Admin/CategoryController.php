<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $r, ?Category $category = null)
    {
        $q = trim((string) $r->string('q'));
        return $this->page('admin.categories.index', 'Kategori', 'Kategori dan subkategori produk.', [
            'categories' => Category::with('parent')->withCount('products', 'children')
                ->when($q !== '', fn ($w) => $w->where('name', 'like', "%$q%"))->orderBy('name')->paginate(10)->withQueryString(),
            'editing' => $category,
            // induk tidak boleh diri sendiri atau turunannya
            'parents' => Category::whereNotIn('id', $category ? $category->branchIds() : [])->orderBy('name')->get(),
        ]);
    }

    public function store(Request $r) { return $this->save($r, new Category); }
    public function update(Request $r, Category $category) { return $this->save($r, $category); }

    private function save(Request $r, Category $category)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'parent_id' => ['nullable', 'exists:categories,id', Rule::notIn($category->exists ? $category->branchIds() : [])],
        ], ['parent_id.not_in' => 'Induk tidak boleh diri sendiri atau subkategorinya.']);
        if (! $category->exists) {
            $slug = $base = Str::slug($d['name']) ?: 'kategori';
            for ($i = 2; Category::where('slug', $slug)->exists(); $i++) $slug = "$base-$i";
            $category->slug = $slug;
        }
        $category->fill(['name' => $d['name'], 'parent_id' => $d['parent_id'] ?? null])->save();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori disimpan.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists() || $category->children()->exists()) {
            return back()->withErrors(['name' => 'Kategori masih punya produk atau subkategori.']);
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori dihapus.');
    }
}
