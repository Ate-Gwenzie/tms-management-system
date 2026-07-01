<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Seminar;
use App\Models\EventSession;
use App\Models\Enrollment; 
use Illuminate\Support\Facades\Auth;

class SeminarController extends Controller
{
    /**
     * Display a listing of upcoming seminars for clients.
     */
    public function index(Request $request)
    {
        $currentUserId = auth()->check() ? auth()->user()->user_id : 0;
        
        // Catch filters from input requests
        $search = $request->input('search');
        $category = $request->input('category');

        $query = \DB::table('events')
            ->leftJoin('enrollments', function($join) use ($currentUserId) {
                $join->on('events.event_id', '=', 'enrollments.event_id')
                     ->where('enrollments.client_id', '=', $currentUserId);
            });

        // 1. Keyword search close to title or description values
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('events.title', 'LIKE', '%' . $search . '%')
                  ->orWhere('events.description', 'LIKE', '%' . $search . '%');
            });
        }

        // 2. Filter by Category (Updated to use direct column lookup)
        if (!empty($category)) {
            $query->where('events.category', '=', $category);
        }

        $seminars = $query->select([
                'events.event_id',
                'events.event_id as id', 
                'events.instructor_id as host_id', 
                'events.instructor_id',
                'events.title', 
                'events.description', 
                'events.status', 
                'events.capacity', 
                'events.category', 
                'events.image_path',
                \DB::raw('CASE WHEN enrollments.enrollment_id IS NOT NULL THEN 1 ELSE 0 END as isEnrolled')
            ])
            ->get();

        return view('client.seminars', compact('seminars', 'search', 'category'));
    }

    /**
     * Display a standalone, searchable list of events the logged-in user is enrolled in.
     */
    public function joinedEvents(Request $request)
    {
        $currentUserId = auth()->check() ? auth()->user()->user_id : 0;
        $search = $request->input('search');

        $query = \DB::table('events')
            ->join('enrollments', function($join) use ($currentUserId) {
                $join->on('events.event_id', '=', 'enrollments.event_id')
                     ->where('enrollments.client_id', '=', $currentUserId);
            });

        // Search filtering logic inside your personal schedule archive
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('events.title', 'LIKE', '%' . $search . '%')
                  ->orWhere('events.description', 'LIKE', '%' . $search . '%');
            });
        }

        $joinedSeminars = $query->select([
                'events.event_id',
                'events.title',
                'events.description',
                'events.capacity',
                'events.status',
                'events.category',
                'events.image_path',
                'enrollments.enrollment_id as isEnrolled'
            ])
            ->get();

        return view('client.yourEvents', compact('joinedSeminars', 'search'));
    }

    /**
     * Display the form for creating a new seminar event.
     */
    public function create()
    {
        return view('client.addEvent');
    }

    /**
     * Store a newly created seminar track in the database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|string|max:255',
            'capacity'    => 'required|integer',
            'status'      => 'required|string|in:upcoming,ongoing,completed',
            'image_path'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $seminar = new Seminar();
        $seminar->title = $validatedData['title'];
        $seminar->description = $validatedData['description'];
        $seminar->category = $validatedData['category']; 
        $seminar->capacity = $validatedData['capacity'];
        $seminar->status = $validatedData['status'];
        $seminar->type_id = 1; 
        $seminar->instructor_id = auth()->user()->user_id; 
        $seminar->instructor_role_id = auth()->user()->role_id;

        if ($request->hasFile('image_path')) {
            $image = $request->file('image_path');
            $path = $image->store('seminars', 'public'); 
            $seminar->image_path = 'storage/' . $path;
        }

        // TURN OFF Foreign Key checks temporarily for this transaction
        \DB::statement('PRAGMA foreign_keys = OFF;');

        $seminar->save();

        // TURN ON Foreign Key checks back on immediately after
        \DB::statement('PRAGMA foreign_keys = ON;');

        return redirect()->route('client.seminars.index')->with('success', 'Seminar track published successfully!');
    }

    /**
     * Display the details of a single seminar with its associated timeline sessions.
     */
    public function show($id)
    {
        $seminar = Seminar::with(['sessions' => function($query) {
            $query->orderBy('start_date', 'asc');
        }])->findOrFail($id);

        $isEnrolled = false;
        if (Auth::check()) {
            $isEnrolled = Enrollment::where('event_id', $seminar->event_id)
                                    ->where('client_id', Auth::user()->user_id)
                                    ->exists();
        }

        $ticketId = Auth::check() ? 'ENROLL-USER-' . Auth::user()->user_id . '-SEM-' . $seminar->event_id : null;
        $sessions = $seminar->sessions;

        return view('client.event', compact('seminar', 'sessions', 'isEnrolled', 'ticketId'));
    }

    /**
     * Connect registration form button actions to the enrollments table layout
     */
    public function register(Request $request, $event_id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to register.');
        }

        $clientId = Auth::user()->user_id;

        $alreadyEnrolled = Enrollment::where('event_id', $event_id)
                                     ->where('client_id', $clientId)
                                     ->exists();

        if ($alreadyEnrolled) {
            return redirect()->back()->with('error', 'You are already registered for this seminar track.');
        }

        Enrollment::create([
            'event_id'          => $event_id,
            'client_id'         => $clientId,
            'attendance_status' => 'Registered',
            'payment_status'    => 'N/A'
        ]);

        return redirect()->back()->with('success', 'Your seat registration has been successfully secured!');
    }

    /**
     * Clear client registration seats from the enrollment dataset rows
     */
    public function unregister($event_id)
    {
        if (!Auth::check()) {
            return redirect()->back();
        }

        Enrollment::where('event_id', $event_id)
                  ->where('client_id', Auth::user()->user_id)
                  ->delete();

        return redirect()->back()->with('success', 'Your seminar registration has been canceled.');
    }

    /**
     * Manage a specific seminar track.
     */
    public function manage($id)
    {
        $seminar = Seminar::with(['sessions' => function($query) {
            $query->orderBy('start_date', 'asc');
        }])->findOrFail($id);

        if (auth()->user()->role_id !== 1 && $seminar->instructor_id !== auth()->user()->user_id) {
            abort(403, 'Unauthorized access to seminar management workspace.');
        }

        return view('client.manage', compact('seminar'));
    }

    /**
     * Update the specified seminar track details in the database.
     */
    public function update(Request $request, $id)
    {
        $seminar = Seminar::findOrFail($id);

        if (auth()->user()->role_id !== 1 && $seminar->instructor_id !== auth()->user()->user_id) {
            abort(403, 'Unauthorized operation on seminar track.');
        }

        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'capacity'    => 'required|integer',
            'status'      => 'required|string|in:upcoming,ongoing,completed',
            'image_path'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $seminar->title = $validatedData['title'];
        $seminar->description = $validatedData['description'];
        $seminar->capacity = $validatedData['capacity'];
        $seminar->status = $validatedData['status'];

        if ($request->hasFile('image_path')) {
            $image = $request->file('image_path');
            $path = $image->store('seminars', 'public'); 
            $seminar->image_path = 'storage/' . $path;
        }

        $seminar->save();

        return redirect()->route('client.seminars.index')->with('success', 'Seminar configuration modified successfully!');
    }

    /**
     * Store a newly created session/event linked to a specific seminar.
     */
    public function storeSession(Request $request, $id)
    {
        $seminar = Seminar::findOrFail($id);

        $validated = $request->validate([
            'session_title' => 'required|string|max:255',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after:start_date', 
            'location'      => 'required|string|max:255',
        ]);

        $session = new EventSession();
        $session->session_title = $validated['session_title'];
        $session->start_date    = $validated['start_date'];
        $session->end_date      = $validated['end_date'];
        $session->location      = $validated['location'];
        $session->event_id      = $seminar->event_id; 
        $session->save();

        return redirect()->back()->with('success', 'Session added successfully!');
    }
}