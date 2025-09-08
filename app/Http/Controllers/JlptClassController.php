<?php

namespace App\Http\Controllers;

use App\Models\JlptClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enrollment;

class JlptClassController extends Controller
{
    /**
     * Show the admin page with all JLPT classes.
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $jlptClasses = JlptClass::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('level', 'like', "%$q%")
                        ->orWhere('day', 'like', "%$q%")
                        ->orWhere('teacher', 'like', "%$q%")
                        ->orWhere('location', 'like', "%$q%")
                        ->orWhere('status', 'like', "%$q%")
                        ->orWhere('price', 'like', "%$q%");
                });
            })
            ->latest()
            ->get();

        $jlptEnrollments = \App\Models\Enrollment::with(['user', 'jlptClass'])
            ->whereNotNull('jlpt_class_id')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('superadmin.jlpt-preparation-admin', compact('jlptClasses', 'q', 'jlptEnrollments'));
    }

    /**
     * Store a new class.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'level' => 'required|string',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'teacher' => 'required|string',
            'location' => 'required|string',
            'seats' => 'required|integer|min:0',
            'price' => 'required|numeric',
        ]);

        // Auto status based on seats
        $data['status'] = $data['seats'] == 0 ? 'full' : 'available';

        JlptClass::create($data);

        return redirect()->route('jlpt.admin')->with('success', 'Class added successfully!');
    }

    /**
     * Show the edit form for a class.
     */
    public function edit(JlptClass $jlptClass)
    {
        $jlptClasses = JlptClass::all();
        $editClass = $jlptClass;
        $jlptEnrollments = \App\Models\Enrollment::with(['user', 'jlptClass'])
            ->whereNotNull('jlpt_class_id')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('superadmin.jlpt-preparation-admin', compact('jlptClasses', 'editClass', 'jlptEnrollments'));
    }

    /**
     * Update an existing class.
     */
    public function update(Request $request, JlptClass $jlptClass)
    {
        $data = $request->validate([
            'level' => 'required|string',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'teacher' => 'required|string',
            'location' => 'required|string',
            'seats' => 'required|integer|min:0',
            'price' => 'required|numeric',
        ]);

        // Auto status based on seats
        $data['status'] = $data['seats'] == 0 ? 'full' : 'available';

        $jlptClass->update($data);

        return redirect()->route('jlpt.admin')->with('success', 'Class updated successfully!');
    }

    /**
     * Delete a class.
     */
    public function destroy(JlptClass $jlptClass)
    {
        $jlptClass->delete();
        return redirect()->route('jlpt.admin')->with('success', 'Class deleted successfully!');
    }

    /**
     * Public JLPT preparation page (frontend).
     */
        public function preparationPage()
        {
            // Group classes by level (N1, N2, etc.)
            $jlptClasses = JlptClass::all()->groupBy('level');

            $enrolledClassIds = [];
            if (Auth::check()) {
                $enrolledClassIds = Enrollment::where('user_id', Auth::id())
                    ->pluck('jlpt_class_id')
                    ->all();
            }

            return view('jlpt-preparation', compact('jlptClasses', 'enrolledClassIds'));
        }
}
