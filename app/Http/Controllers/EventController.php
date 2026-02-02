<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\event;
class EventController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $categories = Event::select('category')->distinct()->pluck('category');

        $events = Event::when($search, function ($query, $search) {
            return $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        })->orderBy('date', 'asc')->get();

        return view('events.index', compact('events', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'date' => 'required|date|after:today', // التحقق من أن التاريخ مستقبلي [4]
            'location' => 'required',
            'category' => 'required',
        ]);

        Event::create($validated);
        return redirect()->route('events.index')->with('success', 'Event Created!');
    }
}
