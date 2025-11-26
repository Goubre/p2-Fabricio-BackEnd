<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller{
    public function index(){
        $categories=Category::orderBy('id','desc')->paginate(10);
        return view('categories.index',compact('categories'));
    }
    public function create(){
        return view('categories.create');
    }
    public function store(Request $r){
        $d=$r->validate(['nome'=>'required|max:255','descricao'=>'nullable']);
        Category::create($d);
        return redirect()->route('categories.index');
    }
    public function edit(Category $category){
        return view('categories.edit',compact('category'));
    }
    public function update(Request $r,Category $category){
        $d=$r->validate(['nome'=>'required|max:255','descricao'=>'nullable']);
        $category->update($d);
        return redirect()->route('categories.index');
    }
    public function destroy(Category $category){
        $category->delete();
        return redirect()->route('categories.index');
    }
}
