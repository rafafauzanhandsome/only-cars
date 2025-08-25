<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
        'title' => 'required',
        'description' => 'required',
        'date' => 'required|date',
        'time' => 'required',
        'location' => 'required',
        'cover_image' => 'required|image|mimes:jpg,png,jpeg,gif|max:5120',
    ]);

    // handle upload gambar
    $imagePath = null;
    if ($request->hasFile('cover_image')) {
        $imagePath = $request->file('cover_image')->store('events', 'public');
    }

    \Log::info('Data yang dikirim:', $request->all());
        Event::create([
        'title' => $request->title,
        'description' => $request->description,
        'date' => $request->date,
        'time' => $request->time,
        'location' => $request->location,
        'cover_image' => $imagePath,
    ]);

    return redirect()->route('events.index')->with('success', 'Event berhasil dibuat!');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
        'title' => 'required',
        'date' => 'required|date',
        'time' => 'required',
        'location' => 'required',
        'description' => 'required',
        'cover_image' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->except('cover_image');

        if ($request->hasFile('cover_image')) {
            // hapus cover lama kalau ada
            if ($event->cover_image && Storage::disk('public')->exists($event->cover_image)) {
                Storage::disk('public')->delete($event->cover_image);
            }

            // simpan cover baru
            $data['cover_image'] = $request->file('cover_image')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('events.index')->with('success', 'Event berhasil diupdate');
    }

    public function destroy(Event $event)
    {
        // hapus cover dari storage
        if ($event->cover_image && Storage::disk('public')->exists($event->cover_image)) {
            Storage::disk('public')->delete($event->cover_image);
        }

        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus');
    }
}
