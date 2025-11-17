<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class EventsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = (object)[];

        $data->events = Event::all();

        return view('events.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'status' => 'required|string|in:upcoming,ongoing,completed',
            'description' => 'nullable|string',
        ]);

        $user_id = Auth::id();
        $event_id = $request->event_id ?? null;
        $message = '';

        if($event_id) {
            $event = Event::findOrFail($event_id);

            $event->updated_by = $user_id;

            $message = 'Evento actualizado correctamente.';
        }

        if(!$event_id) {
            $event = new Event();

            $event->created_by = $user_id;
            $event->updated_by = $user_id;

            $message = 'Evento creado correctamente.';
        }

        $file = $request->file('avatar');

        if ($file) {
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/event_avatars', $filename);

            $event->avatar = $filename;
        }

        $event->name = $validated['name'];
        $event->date = Carbon::parse($validated['date'])->utc();
        $event->location = $validated['location'] ?? null;
        $event->status = $validated['status'];
        $event->description = $validated['description'] ?? null;
        $event->save();

        return redirect()->route('events')->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
