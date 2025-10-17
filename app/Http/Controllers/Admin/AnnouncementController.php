<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AnnouncementImage;
use App\Models\AnnouncementFile;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', [
            'announcements' => Announcement::with(['images', 'files'])
                ->latest()
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'images'      => 'nullable|array|max:10',
            'images.*'    => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'files'       => 'nullable|array|max:5',
            'files.*'     => 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:2048',
        ]);

        $announcement = Announcement::create([
            'title'       => $validated['title'],
            'description' => $validated['description'],
        ]);

        if ($request->hasFile('images')) {
            $i = 0;
            foreach ($request->file('images') as $image) {
                $path = $image->store('announcements/images', 'public');
                AnnouncementImage::create([
                    'announcement_id' => $announcement->id,
                    'path'            => $path,
                    'sort_order'      => $i++,
                ]);
            }
        }

        if ($request->hasFile('files')) {
            $i = 0;
            foreach ($request->file('files') as $file) {
                $path = $file->store('announcements/files', 'public');
                AnnouncementFile::create([
                    'announcement_id' => $announcement->id,
                    'path'            => $path,
                    'original_name'   => $file->getClientOriginalName(),
                    'mime_type'       => $file->getMimeType(),
                    'sort_order'      => $i++,
                ]);
            }
        }

        return redirect()->route('admin.announcements.index')
            ->with('success', 'E\'lon muvaffaqiyatli qo\'shildi!');
    }

    public function edit(Announcement $announcement): View
    {
        $announcement->load(['images', 'files']);
        return view('admin.announcements.edit', ['announcement' => $announcement]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'images'           => 'nullable|array|max:10',
            'images.*'         => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'files'            => 'nullable|array|max:5',
            'files.*'          => 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:2048',
            'keep_image_ids'   => 'nullable|array',
            'keep_file_ids'    => 'nullable|array',
        ]);

        $announcement->update([
            'title'       => $validated['title'],
            'description' => $validated['description'],
        ]);

        $keepImageIds = collect($request->input('keep_image_ids', []))
            ->map(fn($v) => (int)$v)
            ->filter()
            ->values()
            ->all();

        $announcement->load('images');
        foreach ($announcement->images as $img) {
            if (!in_array($img->id, $keepImageIds, true)) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            }
        }

        $keepFileIds = collect($request->input('keep_file_ids', []))
            ->map(fn($v) => (int)$v)
            ->filter()
            ->values()
            ->all();

        $announcement->load('files');
        foreach ($announcement->files as $file) {
            if (!in_array($file->id, $keepFileIds, true)) {
                Storage::disk('public')->delete($file->path);
                $file->delete();
            }
        }

        if ($request->hasFile('images')) {
            $maxSort = (int)($announcement->images()->max('sort_order') ?? -1);
            foreach ($request->file('images') as $image) {
                $path = $image->store('announcements/images', 'public');
                $announcement->images()->create([
                    'path'       => $path,
                    'sort_order' => ++$maxSort,
                ]);
            }
        }

        if ($request->hasFile('files')) {
            $maxSort = (int)($announcement->files()->max('sort_order') ?? -1);
            foreach ($request->file('files') as $file) {
                $path = $file->store('announcements/files', 'public');
                $announcement->files()->create([
                    'path'          => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type'     => $file->getMimeType(),
                    'sort_order'    => ++$maxSort,
                ]);
            }
        }

        return redirect()->route('admin.announcements.edit', $announcement)
            ->with('success', 'E\'lon muvaffaqiyatli yangilandi!');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->load(['images', 'files']);

        foreach ($announcement->images as $img) {
            Storage::disk('public')->delete($img->path);
            $img->delete();
        }

        foreach ($announcement->files as $file) {
            Storage::disk('public')->delete($file->path);
            $file->delete();
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'E\'lon o\'chirildi!');
    }

    public function destroyImage(Announcement $announcement, AnnouncementImage $image): RedirectResponse
    {
        if ($image->announcement_id !== $announcement->id) {
            abort(403, 'Unauthorized');
        }

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return redirect()->route('admin.announcements.edit', $announcement)
            ->with('success', 'Rasm o\'chirildi!');
    }

    public function destroyFile(Announcement $announcement, AnnouncementFile $file): RedirectResponse
    {
        if ($file->announcement_id !== $announcement->id) {
            abort(403, 'Unauthorized');
        }

        Storage::disk('public')->delete($file->path);
        $file->delete();

        return redirect()->route('admin.announcements.edit', $announcement)
            ->with('success', 'Fayl o\'chirildi!');
    }
}