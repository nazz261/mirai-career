<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\JlptClass;
use App\Models\SswClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    /**
     * Superadmin: list all enrollments.
     */
    public function indexAll(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $enrollments = Enrollment::with(['user', 'jlptClass'])
            ->when($q !== '', function ($query) use ($q) {
                $query->whereHas('user', function ($uq) use ($q) {
                    $uq->where('name', 'like', "%$q%")
                       ->orWhere('email', 'like', "%$q%");
                })->orWhereHas('jlptClass', function ($cq) use ($q) {
                    $cq->where('level', 'like', "%$q%")
                       ->orWhere('teacher', 'like', "%$q%")
                       ->orWhere('location', 'like', "%$q%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();
        return view('superadmin.enrollments', compact('enrollments', 'q'));
    }

    public function store(Request $request)
    {
        // Disallow admin and superadmin from enrolling
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return back()->with('error', 'Admins and superadmins are not allowed to enroll in classes.');
        }

        $data = $request->validate([
            'jlpt_class_id' => ['nullable', 'exists:jlpt_classes,id'],
            'ssw_class_id' => ['nullable', 'exists:ssw_classes,id'],
        ]);

        if (empty($data['jlpt_class_id']) && empty($data['ssw_class_id'])) {
            return back()->with('error', 'Invalid enrollment target.');
        }

        DB::transaction(function () use ($data) {
            // JLPT enrollment path
            if (!empty($data['jlpt_class_id'])) {
                $jlptClass = JlptClass::lockForUpdate()->findOrFail($data['jlpt_class_id']);

            // Block if already enrolled
            $already = Enrollment::where('user_id', Auth::id())
                ->where('jlpt_class_id', $jlptClass->id)
                ->exists();
            if ($already) {
                abort(409, 'You are already enrolled in this class.');
            }

            if ($jlptClass->status === 'full' || $jlptClass->seats <= 0) {
                abort(409, 'Class is full.');
            }

            Enrollment::create([
                'user_id' => Auth::id(),
                'jlpt_class_id' => $jlptClass->id,
            ]);

            // Decrement seats and update status
            $jlptClass->seats = max(0, (int) $jlptClass->seats - 1);
            if ($jlptClass->seats === 0) {
                $jlptClass->status = 'full';
            }
            $jlptClass->save();
                return;
            }

            // SSW enrollment path
            $sswClass = SswClass::lockForUpdate()->findOrFail($data['ssw_class_id']);

            $already = Enrollment::where('user_id', Auth::id())
                ->where('ssw_class_id', $sswClass->id)
                ->exists();
            if ($already) {
                abort(409, 'You are already enrolled in this class.');
            }

            if ($sswClass->status === 'full' || $sswClass->seats <= 0) {
                abort(409, 'Class is full.');
            }

            Enrollment::create([
                'user_id' => Auth::id(),
                'ssw_class_id' => $sswClass->id,
            ]);

            $sswClass->seats = max(0, (int) $sswClass->seats - 1);
            if ($sswClass->seats === 0) {
                $sswClass->status = 'full';
            }
            $sswClass->save();
        });

        return redirect()->route('my.classes')->with('success', 'Enrolled successfully.');
    }

    public function myClasses()
    {
        // Disallow admin and superadmin from accessing "My Classes"
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'superadmin'], true)) {
            abort(403);
        }

        $enrollments = Enrollment::with('jlptClass')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('my-classes', compact('enrollments'));
    }

    /**
     * Superadmin: delete an enrollment (and restore the seat count/status).
     */
    public function destroy(Enrollment $enrollment)
    {
        DB::transaction(function () use ($enrollment) {
            // Restore JLPT seat if applicable
            if (!empty($enrollment->jlpt_class_id)) {
                $jlptClass = JlptClass::lockForUpdate()->find($enrollment->jlpt_class_id);
                if ($jlptClass) {
                    $jlptClass->seats = (int) $jlptClass->seats + 1;
                    if ($jlptClass->seats > 0 && $jlptClass->status === 'full') {
                        $jlptClass->status = 'available';
                    }
                    $jlptClass->save();
                }
            }

            // Restore SSW seat if applicable
            if (!empty($enrollment->ssw_class_id)) {
                $sswClass = SswClass::lockForUpdate()->find($enrollment->ssw_class_id);
                if ($sswClass) {
                    $sswClass->seats = (int) $sswClass->seats + 1;
                    if ($sswClass->seats > 0 && $sswClass->status === 'full') {
                        $sswClass->status = 'available';
                    }
                    $sswClass->save();
                }
            }

            $enrollment->delete();
        });

        return back()->with('success', 'Enrollment deleted.');
    }
}


