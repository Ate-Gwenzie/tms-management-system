<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Ongoing Events | TMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkSlate: '#082020',
                        iceBlue: '#DDF2F7',
                        softOrange: '#E57A44',
                        terracotta: '#D1432A',
                        deepOcean: '#0C4A60',
                        slateGray: '#5B7582',
                        softMutedTeal: '#4F9DA6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen font-sans text-gray-900">

    <div class="max-w-5xl mx-auto p-4 sm:p-8">
        
        <div class="mb-6">
            <a href="/auth/login.blade.php" class="text-xs font-bold text-deepOcean hover:text-softMutedTeal transition">&larr; Back to Dashboard</a>
        </div>

        <div class="border-b border-gray-100 pb-6 mb-8">
            <div class="flex items-center gap-3">
                <h1 class="text-3xl font-black text-darkSlate tracking-tight">Live Seminar Hub</h1>
                <span class="bg-emerald-50 text-emerald-700 font-bold text-[10px] uppercase px-2 py-0.5 rounded-full tracking-wider animate-pulse border border-emerald-200">
                    Live Sync Active
                </span>
            </div>
            <p class="text-sm text-slateGray mt-1">Explore live, ongoing educational training modules and instantly drop into open event streams.</p>
        </div>

        <div class="w-full">
            @if(isset($events) && count($events) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($events as $event)
                        <div class="bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-md transition">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-softOrange bg-orange-50 px-2 py-0.5 rounded">Ongoing</span>
                            <h3 class="text-lg font-bold text-darkSlate mt-2">{{ $event->title }}</h3>
                            <p class="text-xs text-slateGray mt-1">Hosted by {{ $event->host_name }}</p>
                            <button class="mt-4 w-full bg-deepOcean text-white text-xs font-bold py-2 rounded-lg hover:bg-softMutedTeal transition">
                                Join Active Session
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center max-w-xl mx-auto mt-8">
                    <div class="w-16 h-16 bg-gray-50 border border-gray-100 text-slateGray/40 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-lg font-black text-darkSlate tracking-tight">No Seminars Running Right Now</h3>
                    <p class="text-xs text-slateGray max-w-sm mx-auto leading-relaxed mt-1">
                        There are currently no active, live-status training modules running on the cluster network. Please verify scheduled timelines with your session host.
                    </p>

                    <div class="mt-6 pt-5 border-t border-gray-50 flex justify-center gap-4">
                        <a href="/auth/login.blade.php" class="bg-gray-100 text-darkSlate text-xs font-bold px-4 py-2.5 rounded-lg hover:bg-gray-200 transition">
                            Return to Hub
                        </a>
                        <button onclick="window.location.reload();" class="border border-gray-200 text-slateGray text-xs font-bold px-4 py-2.5 rounded-lg hover:bg-gray-50 transition flex items-center gap-1.5">
                            <svg class="w-3 h-3 text-slateGray" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.253 8H18"></path>
                            </svg>
                            Refresh Feed
                        </button>
                    </div>
                </div>
            @endif
        </div>

    </div>

</body>
</html>