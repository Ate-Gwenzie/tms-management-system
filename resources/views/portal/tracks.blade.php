<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Sessions | TMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen font-sans text-gray-900">

    <div class="max-w-5xl mx-auto p-4 sm:p-8">
        <div class="mb-6">
            <a href="{{ route('portal.host') }}" class="text-xs font-bold text-cyan-800 hover:text-cyan-600 transition">&larr; Back to Dashboard</a>
        </div>

        <h1 class="text-3xl font-black text-slate-800 tracking-tight mb-8">Live Session Tracking</h1>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
            <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 animate-pulse">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-1">Session Monitor Active</h3>
            <p class="text-sm text-slate-500 max-w-sm mx-auto">This panel layout is ready to stream active seminar data and attendee lists.</p>
        </div>
    </div>

</body>
</html>