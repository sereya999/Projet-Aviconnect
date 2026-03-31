<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('order')->get();
        return view('dashboard.superadmin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('dashboard.superadmin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp',
            'link' => 'nullable|url',
        ]);

        $path = $request->file('image')->store('banners', 'public');

        Banner::create([
            'title' => $request->title,
            'image_path' => 'storage/' . $path,
            'link' => $request->link,
            'is_active' => true,
            'order' => Banner::max('order') + 1,
        ]);

        return redirect()->route('superadmin.banners.index')
            ->with('success', 'Bannière ajoutée avec succès.');
    }

    public function edit(Banner $banner)
    {
        return view('dashboard.superadmin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('banners', 'public');
            $banner->image_path = 'storage/' . $path;
        }

        $banner->update([
            'title' => $request->title,
            'link' => $request->link,
            'order' => $request->order,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('superadmin.banners.index')
            ->with('success', 'Bannière mise à jour.');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return back()->with('success', 'Bannière supprimée.');
    }
}
