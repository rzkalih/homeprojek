<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::paginate(5);
        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required',
            'date'   => 'required|date',
            'status' => 'required',
        ]);

        Activity::create($request->all());

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Activity added successfully');
    }

    public function edit($id)
    {
        $activity = Activity::findOrFail($id);
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'date'   => 'required|date',
            'status' => 'required|string',
        ]);

        $activity = Activity::findOrFail($id);
        $activity->update([
            'name'   => $request->name,
            'date'   => $request->date,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Activity updated successfully!');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Activity deleted successfully');
    }
}
