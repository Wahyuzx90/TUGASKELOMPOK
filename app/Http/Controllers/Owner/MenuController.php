<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function index()
    {
        // Cek role owner
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Unauthorized access. Owner only.');
        }
        
        $menus = Menu::orderBy('name')->get();
        return view('owner.menus', compact('menus'));
    }
    
    public function create()
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Unauthorized access. Owner only.');
        }
        
        return view('owner.menu-form');
    }
    
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Unauthorized access. Owner only.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_ko' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'price' => 'required|integer|min:0',
            'emoji' => 'nullable|string',
            'bg_class' => 'nullable|string',
            'is_available' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);
        
        $menu = new Menu();
        $menu->name = $request->name;
        $menu->name_ko = $request->name_ko;
        $menu->description = $request->description;
        $menu->category = $request->category;
        $menu->price = $request->price;
        $menu->emoji = $request->emoji ?? '🍽️';
        $menu->bg_class = $request->bg_class ?? 'bg-k1';
        $menu->is_available = $request->has('is_available');
        $menu->is_featured = $request->has('is_featured');
        $menu->save();
        
        return redirect()->route('owner.menus')->with('success', 'Menu berhasil ditambahkan!');
    }
    
    public function edit($id)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Unauthorized access. Owner only.');
        }
        
        $menu = Menu::findOrFail($id);
        return view('owner.menu-form', compact('menu'));
    }
    
    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Unauthorized access. Owner only.');
        }
        
        $menu = Menu::findOrFail($id);
        $menu->name = $request->name;
        $menu->name_ko = $request->name_ko;
        $menu->description = $request->description;
        $menu->category = $request->category;
        $menu->price = $request->price;
        $menu->emoji = $request->emoji ?? '🍽️';
        $menu->bg_class = $request->bg_class ?? 'bg-k1';
        $menu->is_available = $request->has('is_available');
        $menu->is_featured = $request->has('is_featured');
        $menu->save();
        
        return redirect()->route('owner.menus')->with('success', 'Menu berhasil diperbarui!');
    }
    
    public function destroy($id)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Unauthorized access. Owner only.');
        }
        
        $menu = Menu::findOrFail($id);
        $menu->delete();
        
        return redirect()->route('owner.menus')->with('success', 'Menu berhasil dihapus!');
    }
}