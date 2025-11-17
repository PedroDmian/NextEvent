<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = (object)[];
        $data->activities = Activity::all();

        return view('activities.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('activities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        $user_id = Auth::id();
        $activity_id = $request->activity_id;

        if ($activity_id) :
            $activity = Activity::find($activity_id);

            $activity->updated_by = $user_id;

            $message = 'Actividad actualizada correctamente.';
        endif;

        if (!$activity_id) :
            $activity = new Activity();

            $activity->created_by = $user_id;
            $activity->updated_by = $user_id;

            $message = 'Actividad creada correctamente.';
        endif;

        $activity->name = $request->name;
        $activity->description = $request->description;

        $activity->save();

        return redirect()->route('activities')->with('success', $message);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $activity = Activity::find($id);

        return view('activities.create', compact('activity'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user_id = Auth::id();

        $activity = Activity::find($id);
        $activity->updated_by = $user_id;
        $activity->save();
        $activity->delete();

        return redirect()->route('activities')->with('success', 'Actividad eliminada correctamente.');
    }
}
