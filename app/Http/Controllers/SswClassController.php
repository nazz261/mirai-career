<?php

namespace App\Http\Controllers;

use App\Models\SswClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SswClassController extends Controller
{
    public function preparationPage()
    {
        $classes = SswClass::all()->groupBy('program');

        $enrolledSswIds = [];
        if (Auth::check()) {
            $enrolledSswIds = \App\Models\Enrollment::where('user_id', Auth::id())
                ->whereNotNull('ssw_class_id')
                ->pluck('ssw_class_id')
                ->all();
        }

        return view('ssw-preparation', [
            'classes' => $classes,
            'enrolledSswIds' => $enrolledSswIds,
        ]);
    }
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $sswClasses = SswClass::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('program', 'like', "%$q%")
                        ->orWhere('day', 'like', "%$q%")
                        ->orWhere('teacher', 'like', "%$q%")
                        ->orWhere('location', 'like', "%$q%")
                        ->orWhere('status', 'like', "%$q%")
                        ->orWhere('price', 'like', "%$q%");
                });
            })
            ->latest()
            ->get();

        $sswEnrollments = \App\Models\Enrollment::with(['user', 'sswClass'])
            ->whereNotNull('ssw_class_id')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('superadmin.ssw-preparation-admin', compact('sswClasses', 'q', 'sswEnrollments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'program' => 'required|string',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'teacher' => 'required|string',
            'location' => 'required|string',
            'seats' => 'required|integer|min:0',
            'price' => 'required|numeric',
        ]);

        $data['status'] = $data['seats'] == 0 ? 'full' : 'available';
        SswClass::create($data);

        return back()->with('success', 'SSW class added successfully!');
    }

    public function edit(SswClass $sswClass)
    {
        $sswClasses = SswClass::all();
        $editClass = $sswClass;
        $sswEnrollments = \App\Models\Enrollment::with(['user', 'sswClass'])
            ->whereNotNull('ssw_class_id')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('superadmin.ssw-preparation-admin', compact('sswClasses', 'editClass', 'sswEnrollments'));
    }

    public function update(Request $request, SswClass $sswClass)
    {
        $data = $request->validate([
            'program' => 'required|string',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'teacher' => 'required|string',
            'location' => 'required|string',
            'seats' => 'required|integer|min:0',
            'price' => 'required|numeric',
        ]);

        $data['status'] = $data['seats'] == 0 ? 'full' : 'available';
        $sswClass->update($data);

        return back()->with('success', 'SSW class updated successfully!');
    }

    public function destroy(SswClass $sswClass)
    {
        $sswClass->delete();
        return back()->with('success', 'SSW class deleted successfully!');
    }
}
