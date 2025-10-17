<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\RegCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    /**
     * Student Dashboard – asosiy sahifa
     */
    public function getStudentDashboard()
    {
        $user = Auth::user();
        $userDetails = optional($user->userDetails); // null-safe
        $departments = Course::query()
            ->whereNotNull('course_dept')
            ->distinct()
            ->pluck('course_dept');

        // Kurslarni id => model tarzida keylash (massiv ofset xatosi ketadi)
        $courses = Course::all()->keyBy('id');

        // Foydalanuvchining ro‘yxatdan o‘tgan kurslarini olish
        $submittedCourses = RegCourse::with('course')
            ->where('user_id', $user->id)
            ->get();

        return view('student-dashboard', compact(
            'user', 'userDetails', 'departments', 'courses', 'submittedCourses'
        ));
    }

    /**
     * Profil ma’lumotlarini yangilash sahifasi
     */
    public function showuserUpdatePage(User $user)
    {
        $userDetails = optional($user->userDetails);
        return view('update-student-profile', compact('user', 'userDetails'));
    }

    /**
     * Student profilini yangilash
     */
    public function updateStudentUser(User $user, Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'mobile_no' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        $userDetail = $user->userDetails;
        if (!$userDetail) {
            return back()->withErrors(['userDetails' => 'User details not found.']);
        }

        // Rasmni saqlash
        $imageName = $userDetail->image_path;
        if ($request->hasFile('image_path')) {
            $image = $request->file('image_path');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/images/users'), $imageName);
        }

        // Ma’lumotlarni yangilash
        $userDetail->update([
            'email' => $request->email,
            'image_path' => $imageName,
            'mobile_no' => $request->mobile_no,
            'address' => $request->address,
        ]);

        return redirect()->route('student-dashboard')->with('success', 'Student updated successfully.');
    }

    /**
     * Kurs qo‘shish
     */
    public function addUserCourse(Request $request)
    {
        $request->validate([
            'department' => 'required|string',
            'course' => 'required|integer|exists:courses,id',
        ]);

        $userId = Auth::id();

        // Avval kurs ro‘yxatga olinganini tekshirish
        $exists = RegCourse::where('user_id', $userId)
            ->where('course_id', $request->course)
            ->exists();

        if ($exists) {
            return back()->withErrors(['course' => 'You have already registered for this course.']);
        }

        RegCourse::create([
            'user_id' => $userId,
            'course_id' => $request->course,
        ]);

        return redirect()->route('student-dashboard', ['selected_section' => 'Course Reg'])
            ->with('success', 'Course added successfully.');
    }

    /**
     * Kursni o‘chirish
     */
    public function deleteUserCourse(RegCourse $regCourse)
    {
        if ($regCourse->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $regCourse->delete();

        return redirect()->route('student-dashboard', ['selected_section' => 'Show Course'])
            ->with('success', 'Course removed successfully.');
    }
}
