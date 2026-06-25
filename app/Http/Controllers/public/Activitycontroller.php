<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Activity;

class ActivityController extends Controller
{
    /**
     * Tampilkan daftar aktivitas untuk publik
     */
    public function index()
    {
        $activities = Activity::latest()
            ->paginate(10);

        return view('publik.activities.index', compact('activities'));
    }

    /**
     * (Optional) Detail activity untuk publik
     */
    public function show($id)
    {
        $activity = Activity::findOrFail($id);

        return view('publik.activities.show', compact('activity'));
    }
}
