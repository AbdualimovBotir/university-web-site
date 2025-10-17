<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminEvent;
use App\Models\AdminEventImage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminEventController extends Controller
{
    public function index(): View
    {
        return view('admin.events.index', [
            'events' => AdminEvent::with('images')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'date'        => 'required|date',
            'location'    => 'required|string|max:255',
            'description' => 'required|string',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        $event = AdminEvent::create($request->only('title','date','location','description'));

        if ($request->hasFile('images')) {
            $i = 0;
            foreach ($request->file('images') as $file) {
                $path = $file->store('admin-events', 'public');
                AdminEventImage::create([
                    'admin_event_id' => $event->id,
                    'path'           => $path,
                    'sort_order'     => $i++,
                ]);
            }
        }

        return redirect()->route('admin.events.index')
            ->with('success', 'Tadbir muvaffaqiyatli qo‘shildi!');
    }

    public function edit(AdminEvent $event): View
    {
        $event->load('images');
        return view('admin.events.edit', ['event' => $event]);
    }

    public function update(Request $request, AdminEvent $event): RedirectResponse
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'date'           => 'required|date',
            'location'       => 'required|string|max:255',
            'description'    => 'required|string',
            'images'         => 'nullable|array',
            'images.*'       => 'image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'keep_image_ids' => 'nullable|array',
        ]);

        $event->update($request->only('title','date','location','description'));

        // saqlab qolinganlar
        $keep = collect($request->input('keep_image_ids', []))
            ->map(fn($v)=>(int)$v)->filter()->values()->all();

        $event->load('images');
        foreach ($event->images as $img) {
            if (!in_array($img->id, $keep, true)) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            }
        }

        // yangi rasmlar
        if ($request->hasFile('images')) {
            $maxSort = (int)($event->images()->max('sort_order') ?? -1);
            foreach ($request->file('images') as $file) {
                $path = $file->store('admin-events', 'public');
                $event->images()->create([
                    'path'       => $path,
                    'sort_order' => ++$maxSort,
                ]);
            }
        }

        return redirect()->route('admin.events.edit', ['event' => $event->id])
            ->with('success', 'Tadbir muvaffaqiyatli yangilandi!');
    }

    public function destroy(AdminEvent $event): RedirectResponse
    {
        $event->load('images');
        foreach ($event->images as $img) {
            Storage::disk('public')->delete($img->path);
            $img->delete();
        }
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Tadbir o‘chirildi!');
    }

    // Agar alohida rasm o‘chirish route bo‘lsa:
    public function destroyImage(AdminEvent $event, AdminEventImage $image): RedirectResponse
    {
        // Tekshirish: rasm shu event ga tegishli ekanligini kont qil
        if ($image->admin_event_id !== $event->id) {
            abort(403, 'Unauthorized');
        }
        
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return redirect()->route('admin.events.edit', ['event' => $event->id])
            ->with('success', 'Rasm o\'chirildi!');
    }
}