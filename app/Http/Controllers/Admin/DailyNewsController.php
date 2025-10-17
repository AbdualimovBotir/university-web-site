<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyNews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DailyNewsController extends Controller
{
    public function index(): View
    {
        return view('admin.daily-news.index', [
            'news' => DailyNews::latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.daily-news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'icon'       => 'nullable|string',
            'tags'       => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $request->file('image_path')->store('news', 'public');
        }

        $validated['published_at'] = now();

        DailyNews::create($validated);

        return redirect()->route('admin.daily-news.index')
            ->with('success', 'Yangilik muvaffaqiyatli qo‘shildi!');
    }

    public function edit(DailyNews $dailyNews): View
    {
        return view('admin.daily-news.edit', ['news' => $dailyNews]);
    }

    public function update(Request $request, DailyNews $dailyNews): RedirectResponse
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'icon'       => 'nullable|string',
            'tags'       => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            if ($dailyNews->image_path) {
                \Storage::disk('public')->delete($dailyNews->image_path);
            }
            $validated['image_path'] = $request->file('image_path')->store('news', 'public');
        }

        $dailyNews->update($validated);

        return redirect()->route('admin.daily-news.index')
            ->with('success', 'Yangilik muvaffaqiyatli yangilandi!');
    }

    public function destroy(DailyNews $dailyNews): RedirectResponse
    {
        if ($dailyNews->image_path) {
            \Storage::disk('public')->delete($dailyNews->image_path);
        }

        $dailyNews->delete();

        return redirect()->route('admin.daily-news.index')
            ->with('success', 'Yangilik o‘chirildi!');
    }
}
