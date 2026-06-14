<?php
namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller {
    public function index() { 
        $categories = Category::orderBy('order')->get();
        return response()->json(['success'=>true,'data'=>$categories]); 
    }
    public function store(Request $r) {
        $r->validate([
            'name' => 'required|array',
            'name.en' => 'required|string',
        ]);
        $data = $r->all();
        $data['slug'] = Str::slug($r->name['en']);
        $data['is_active'] = $r->boolean('is_active', true);
        $category = Category::create($data);
        return response()->json(['success'=>true, 'data'=>$category]);
    }
    public function show($id) { 
        $category = Category::findOrFail($id);
        return response()->json(['success'=>true,'data'=>$category]); 
    }
    public function update(Request $r, $id) {
        $category = Category::findOrFail($id);
        $r->validate([
            'name' => 'required|array',
            'name.en' => 'required|string',
        ]);
        $data = $r->all();
        $data['is_active'] = $r->boolean('is_active', true);
        $category->update($data);
        return response()->json(['success'=>true, 'data'=>$category]);
    }
    public function destroy($id) { 
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json(['success'=>true]); 
    }
    public function toggle($id) { 
        $category = Category::findOrFail($id);
        $category->update(['is_active' => !$category->is_active]);
        return response()->json(['success'=>true, 'is_active'=>$category->is_active]); 
    }
    public function reorder(Request $r) { 
        foreach ($r->order as $index => $id) {
            Category::where('id', $id)->update(['order' => $index]);
        }
        return response()->json(['success'=>true]); 
    }
}
