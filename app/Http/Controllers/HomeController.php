<?php

namespace App\Http\Controllers;

use App\Models\DailyNews;
use App\Models\Announcement;
use App\Models\AdminEvent;
use App\Models\Event;
use App\Models\Notice;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Home sahifasini ko'rsatish
     */
    public function index(): View
    {
        try {
            // ===== DAILY NEWS (KUNLIK YANGILIKLAR) =====
            
            // Featured News - Bosh e'lon (Faqat 1 ta)
            $featured_news = DailyNews::where('is_published', true)
                                      ->where('is_featured', true)
                                      ->orderBy('published_at', 'desc')
                                      ->first();

            // Daily News - Kunlik yangiliklar (6 ta, featured bo'lmaganlar)
            $daily_news = DailyNews::where('is_published', true)
                                    ->where('is_featured', false)
                                    ->orderBy('published_at', 'desc')
                                    ->limit(6)
                                    ->get();

            // Agar featured news yo'q bo'lsa, birinchi yangilikni featured sifatida ko'rsatamiz
            if (!$featured_news && $daily_news->count() > 0) {
                $featured_news = $daily_news->first();
                $daily_news = $daily_news->skip(1);
            }

            // ===== ADMIN EVENTS (ADMIN PANELDAN QO'SHILGAN TADBIRLAR) =====
            $admin_events = AdminEvent::where('is_published', true)
                                       ->orderBy('date', 'desc')
                                       ->limit(4)
                                       ->get();

            // ===== EVENTS (LEGACY - MAVJUD TADBIRLAR) =====
            $events = Event::orderBy('date', 'desc')
                           ->limit(4)
                           ->get();

            // ===== ANNOUNCEMENTS (ADMIN PANELDAN RASMIY E'LONLAR) =====
            $announcements = Announcement::where('is_published', true)
                                          ->latest()
                                          ->limit(5)
                                          ->get();

            // ===== NOTICES (LEGACY - MAVJUD E'LONLAR) =====
            $notices = Notice::latest()
                             ->limit(5)
                             ->get();

            // ===== STATISTIKA =====
            
            // Talabalar soni
            $totalStudents = User::where('is_admin', false)
                                  ->count();

            // O'qituvchilar soni
            $totalTeachers = User::where('is_admin', true)
                                  ->count();

            // Fakultetlar soni (ixtiyoriy - agar Department modeli bo'lsa)
            $totalFaculties = 4;

            // Fanlar soni (ixtiyoriy - agar Course modeli bo'lsa)
            $totalCourses = 120;

            // ===== HOME SAHIFAGA MA'LUMOTLARNI YUBORISH =====
            return view('home', [
                // Kunlik yangiliklar
                'featured_news'   => $featured_news,
                'daily_news'      => $daily_news,

                // Admin Panel ma'lumotlari
                'admin_events'    => $admin_events,
                'announcements'   => $announcements,

                // Legacy ma'lumotlari (eski)
                'events'          => $events,
                'notices'         => $notices,

                // Statistika
                'totalStudents'   => $totalStudents,
                'totalTeachers'   => $totalTeachers,
                'totalFaculties'  => $totalFaculties,
                'totalCourses'    => $totalCourses,
            ]);

        } catch (\Exception $e) {
            // Xatoni log qilish
            \Log::error('HomeController@index Error: ' . $e->getMessage());

            // Xatoga qaramay, bo'sh ma'lumotlar bilan sahifa ko'rsatish
            return view('home', [
                'featured_news'   => null,
                'daily_news'      => collect(),
                'admin_events'    => collect(),
                'announcements'   => collect(),
                'events'          => collect(),
                'notices'         => collect(),
                'totalStudents'   => 0,
                'totalTeachers'   => 0,
                'totalFaculties'  => 0,
                'totalCourses'    => 0,
            ]);
        }
    }
}
?>