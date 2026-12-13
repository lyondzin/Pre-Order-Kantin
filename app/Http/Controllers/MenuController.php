<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
   public function index(Request $request)
{
    $user = auth()->user();
    $onlyMine = $user->isSeller() && $request->boolean('mine');

    $menus = Menu::with('seller')
        ->when($onlyMine, fn ($q) => $q->where('user_id', $user->id))
        ->latest()
        ->paginate(12)
        ->withQueryString();

    return view('menus.index', compact('menus', 'onlyMine'));
}

   public function available(Request $request)
{
    $date = $request->input('date', now()->toDateString());

    $menus = Menu::where('is_available', true)->get()->map(function ($menu) use ($date) {
        $menu->remaining_quota = $menu->getRemainingQuota($date);
        return $menu;
    });

    return view('menus.available', compact('menus', 'date'));
}

   public function create()
{
    Gate::authorize('create', Menu::class);
    return view('menus.create', ['sellers' => $this->sellers()]);
}

    public function store(MenuRequest $request)
{
    Gate::authorize('create', Menu::class);
    $data = $request->validated();
    $data['user_id'] = auth()->user()->isSeller() ? auth()->id() : ($data['user_id'] ?? null);
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('menus', 'public');
    }
    Menu::create($data);
    return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan');
}

    public function show(Menu $menu)
    {
        return view('menus.show', compact('menu'));
    }

   public function edit(Menu $menu)
{
    Gate::authorize('update', $menu);
    return view('menus.edit', ['menu' => $menu, 'sellers' => $this->sellers()]);
}

private function sellers()
{
    return auth()->user()->isAdmin()
        ? User::where('role', 'seller')->orderBy('name')->get(['id','name'])
        : collect();
}

   public function update(MenuRequest $request, Menu $menu)
{
    Gate::authorize('update', $menu);
    $data = $request->validated();
    if (! auth()->user()->isAdmin()) unset($data['user_id']); // penjual gak bisa pindah kepemilikan
    if ($request->hasFile('image')) {
        if ($menu->image) Storage::disk('public')->delete($menu->image);
        $data['image'] = $request->file('image')->store('menus', 'public');
    }
    $menu->update($data);
    return redirect()->route('menus.index')->with('success', 'Menu berhasil diupdate');
}


   public function destroy(Menu $menu)
{
    Gate::authorize('delete', $menu);
    if ($menu->image) Storage::disk('public')->delete($menu->image);
    $menu->delete();
    return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus');
}
}
