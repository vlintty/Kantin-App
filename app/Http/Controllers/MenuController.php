<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $query = Menu::query();

        if($q){
            $query->where('nama', 'like', "%{$q}%")
                  ->orWhere('kategori', 'like', "%{$q}%");
        }

        $menus = $query->latest()->paginate(8)->withQueryString();

        return view('menu.index', compact('menus','q'));
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'=>'required',
            'deskripsi'=>'nullable',
            'harga'=>'required|numeric',
            'kategori'=>'required',
            'foto'=>'nullable|image'
        ]);

        if($request->file('foto')){
            $data['foto'] = $request->file('foto')->store('menu','public');
        }

        Menu::create($data);
        return redirect()->route('menu.index')->with('success','Menu berhasil ditambahkan');
    }

    public function edit(Menu $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'nama'=>'required',
            'deskripsi'=>'nullable',
            'harga'=>'required|numeric',
            'kategori'=>'required',
            'foto'=>'nullable|image'
        ]);

        if($request->file('foto')){
            if($menu->foto){
                Storage::disk('public')->delete($menu->foto);
            }
            $data['foto'] = $request->file('foto')->store('menu','public');
        }

        $menu->update($data);
        return redirect()->route('menu.index')->with('success','Menu berhasil diupdate');
    }

    public function destroy(Menu $menu)
    {
        if($menu->foto){
            Storage::disk('public')->delete($menu->foto);
        }
        $menu->delete();
        return redirect()->route('menu.index')->with('success','Menu berhasil dihapus');
    }
}
