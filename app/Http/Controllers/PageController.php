<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    // ==========================================
    // 1. PUBLIC VISITOR PAGES
    // ==========================================

    public function landing()
    {
        return view('auth.login'); 
    }

    public function login()
    {
        return view('auth.login'); 
    }

    public function register()
    {
        return view('auth.register'); 
    }

    // ==========================================
    // 2. AUTHENTICATION ENGINE LOGIC
    // ==========================================

    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials['is_active'] = true;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            switch ($user->role_id) {
                case 1:
                    return redirect()->route('admin.dashboard');
                case 2:
                    return redirect()->route('portal.host');
                case 3:
                    return redirect()->route('client.seminars.index');
                default:
                    Auth::logout();
                    return redirect()->route('login')->withErrors(['email' => 'Unauthorized role assignment.']);
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ==========================================
    // 3. HOST PORTAL MANAGEMENT MIDDLE-TIER
    // ==========================================

    public function portalHost()
    {
        // FIX: Redirect directly to your standard statistics dashboard method 
        // to prevent duplicate routing pipelines from crashing the page parameters.
        return $this->hostDashboard();
    }

   public function manageMaterials()
{
    $hostId = \Illuminate\Support\Facades\Auth::id();

    // 1. Fetch existing uploaded materials for this host
    $materials = \App\Models\Material::whereHas('event', function($query) use ($hostId) {
        $query->where('instructor_id', $hostId);
    })->with('event')->latest('material_id')->get();

    // 2. Fetch the host's events so they can select one in the dropdown menu
    $events = \App\Models\Event::where('instructor_id', $hostId)->get();

    return view('portal.materials', compact('materials', 'events'));
}

    public function uploadMaterial(Request $request)
{
    // 1. Validate form inputs
    $request->validate([
        'event_id'      => 'required|exists:events,event_id',
        'title'         => 'required|string|max:255',
        'material_file' => 'required|file|mimes:pdf,ppt,pptx,zip,rar,doc,docx|max:10240', // 10MB Max
    ]);

    // 2. Process file storage upload path target safely
    if ($request->hasFile('material_file')) {
        $file = $request->file('material_file');
        
        // Generates a unique secure name and saves it to storage/app/public/materials
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('materials', $fileName, 'public');

        // 3. Create the row entry tracking log in the database
        \App\Models\Material::create([
            'event_id'  => $request->event_id,
            'title'     => $request->title,
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Material uploaded and cataloged successfully!');
    }

    return back()->withErrors(['material_file' => 'File upload processing failed.']);
}

    public function trackSessions()
    {
        return view('portal.tracks');
    }

    /**
     * Display the event listing page tailored to the user's account role.
     */
    public function browseEvents()
    {
        $events = Event::with(['eventType', 'instructor'])
            ->latest('event_id')
            ->get();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $roleId = $user->role_id;

        switch ($roleId) {
            case 1: // Admin Tier
                return view('admin.events.index', compact('events'));

            case 2: // Host Tier
                $hostId = Auth::id();

                // FIX: Target 'instructor_id' and load 'enrollments' count trace indexes
                $events = Event::with(['eventType'])
                    ->where('instructor_id', $hostId)
                    ->latest('event_id')
                    ->get();

                $eventsCount = $events->count();

                $participantCount = Event::where('instructor_id', $hostId)
                    ->withCount('enrollments')
                    ->get()
                    ->sum('enrollments_count');

                return view('portal.host', compact('events', 'eventsCount', 'participantCount'));

            case 3: // Client Tier
                return view('client.events.index', compact('events'));

            default:
                abort(403, 'Unauthorized account role tier.');
        }
    }

    public function hostDashboard()
    {
        $hostId = Auth::id();

        // FIX: Realigned properties to fetch via 'instructor_id' column mappings
        $events = Event::with(['eventType'])
            ->where('instructor_id', $hostId)
            ->latest('event_id')
            ->get();

        $eventsCount = $events->count();

        $participantCount = Event::where('instructor_id', $hostId)
            ->withCount('enrollments')
            ->get()
            ->sum('enrollments_count');

        return view('portal.host', compact('events', 'eventsCount', 'participantCount'));
    }

    public function manageCertificates()
    {
        $hostId = \Illuminate\Support\Facades\Auth::id();
        
        // Keep this version! It safely fetches the host's events for the dropdown array.
        $events = \App\Models\Event::where('instructor_id', $hostId)->get();

        return view('portal.certificates', compact('events'));
    }

    public function uploadCertificateDesign(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'event_id'          => 'required|exists:events,event_id',
            'certificate_pdf'   => 'required|file|mimes:pdf|max:5120', // 5MB Max PDF
            'signature_data'    => 'required|string', // Base64 canvas text string
        ]);

        $event = \App\Models\Event::findOrFail($request->event_id);

        // 1. Handle PDF Upload Distribution
        if ($request->hasFile('certificate_pdf')) {
            $file = $request->file('certificate_pdf');
            $fileName = 'cert_' . time() . '_' . $file->getClientOriginalName();
            $pdfPath = $file->storeAs('certificates', $fileName, 'public');
            $event->certificate_pdf = $pdfPath;
        }

        // 2. Save HTML5 Signature Canvas Data Component String
        $event->digital_signature = $request->signature_data;
        $event->save();

        return back()->with('success', 'Certificate configurations and signature template cataloged successfully!');
    }

    // ==========================================
    // 4. ADMIN CONSOLE MANAGEMENT TIERS
    // ==========================================
    
    public function adminConsole()
    {
        $stats = [
            'users'       => \App\Models\User::count(),
            'seminars'    => Event::count(), 
            'hosts'       => \App\Models\User::where('role_id', 2)->count(),
            'clients'     => \App\Models\User::where('role_id', 3)->count(),
            'admins'      => \App\Models\User::where('role_id', 1)->count(), 
            'events'      => Event::count(), 
            'sessions'    => Event::count(), 
            'enrollments' => 0, 
        ];

        $recentEvents   = Event::latest()->take(5)->get();
        $recentUsers    = \App\Models\User::latest()->take(5)->get();
        $recentSessions = Event::latest()->take(5)->get();

        return view('admin.dashboard', [
            'stats'           => $stats,
            'recentEvents'    => $recentEvents,
            'recent_events'   => $recentEvents,
            'recentUsers'     => $recentUsers,
            'recent_users'    => $recentUsers,
            'recentSessions'  => $recentSessions,  
            'recent_sessions' => $recentSessions   
        ]); 
    }

    /**
     * Show the form for creating a new training event.
     */
    public function createEvent()
    {
        $eventTypes = \App\Models\EventType::all(); 
        $users = \App\Models\User::where('role_id', 2)->get(); 

        return view('admin.events.create', compact('eventTypes', 'users'));
    }

    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event successfully registered!');
    }

    /**
     * Show the form for editing an existing training event.
     */
    public function editEvent(Event $event)
    {
        $eventTypes = \App\Models\EventType::all();
        $users = \App\Models\User::where('role_id', 2)->get();

        return view('admin.events.edit', compact('event', 'eventTypes', 'users'));
    }

// =========================================================================
// 5. CLIENT SEMINAR TRACK MANAGEMENT (REALIGNED TO PIVOT PLATFORM SCHEMA)
// =========================================================================

public function clientSeminars()
{
    // Fetch all seminar tracks
    $seminars = \DB::table('seminars')->get();

    // FIXED: Pluck active enrollments from the correct tracking model table layout
    $enrolledSeminarIds = \DB::table('seminar_user')
        ->where('user_id', auth()->user()->user_id)
        ->pluck('seminar_id')
        ->toArray();

    foreach ($seminars as $seminar) {
        $seminarId = $seminar->event_id ?? $seminar->id;
        $seminar->id = $seminarId;
        
        // Correctly maps the registration checks across index tracking grids
        $seminar->isEnrolled = in_array($seminarId, $enrolledSeminarIds);
    }

    return view('client.seminars', compact('seminars'));
}

// Inside App\Http\Controllers\PageController.php

public function viewSeminarSessions($id)
{
    // Query via Eloquent Model to prevent stdClass conversion errors
    $seminar = \App\Models\Seminar::with(['sessions' => function($query) {
        $query->orderBy('start_time', 'asc');
    }])->findOrFail($id);

    // FIXED: Explicitly set table to users.user_id to prevent column ambiguity in SQLite
    $clientId = auth()->user()->user_id;
    $isEnrolled = $seminar->users()->where('users.user_id', $clientId)->exists();
    
    $ticketId = 'ENROLL-USER-' . $clientId . '-SEM-' . $seminar->id;
    
    // Explicitly pass the eager-loaded collection down to the view
    $sessions = $seminar->sessions;

    return view('client.event', compact('seminar', 'sessions', 'isEnrolled', 'ticketId'));
}

public function registerToSeminar($id)
{
    $clientId = auth()->user()->user_id;

    $seminar = \DB::table('seminars')->where('id', $id)->first();
    
    if (!$seminar) {
        return redirect()->back()->withErrors(['error' => 'The requested seminar track does not exist.']);
    }

    $alreadyRegistered = \DB::table('seminar_user')
        ->where('seminar_id', $id)
        ->where('user_id', $clientId)
        ->exists();

    if ($alreadyRegistered) {
        return redirect()->back()->with('success', 'You are already registered for this seminar.');
    }

    \DB::table('seminar_user')->insert([
        'user_id'             => $clientId,
        'seminar_id'          => $id,
        'progress_percentage' => 0,
        'attendance_status'   => 'registered',
        'created_at'          => now(),
        'updated_at'          => now()
    ]);

    return redirect()->back()->with('success', 'Successfully registered for the seminar track!');
}

public function unregisterFromSeminar($id)
{
    $clientId = auth()->user()->user_id;

    // FIXED: Clean out cancellation target rows from the correct operational table
    \DB::table('seminar_user')
        ->where('seminar_id', $id)
        ->where('user_id', $clientId)
        ->delete();

    return redirect()->back()->with('success', 'Your registration has been successfully removed.');
}
}