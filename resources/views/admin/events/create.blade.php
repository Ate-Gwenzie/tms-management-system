<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | New Event</title>
    <link rel="icon" type="image/png" href="/images/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkSlate: '#082020',
                        mutedTeal: '#5EAFBF',
                        iceBlue: '#DDF2F7',
                        softOrange: '#E57A44',
                        terracotta: '#D1432A',
                        deepOcean: '#0C4A60',
                        crimson: '#D9534F',
                        mustardGold: '#E6B800',
                        slateGray: '#5B7582',
                        softMutedTeal: '#4F9DA6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900 min-h-screen">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="text-deepOcean font-black tracking-wider text-2xl">TMS SYSTEM</a>
                    <span class="hidden sm:inline text-xs font-bold tracking-[0.24em] text-slateGray uppercase border-l pl-3 border-gray-200">Admin Console</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.events.index') }}" class="text-sm font-semibold text-deepOcean hover:text-softMutedTeal transition flex items-center gap-1">
                        ← Back to Management
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        
        <section class="bg-white border border-gray-100 rounded-2xl p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center text-xs font-bold tracking-wider text-softOrange uppercase bg-orange-50 px-3 py-1 rounded-full border border-orange-100">Scheduling Console</span>
                <h1 class="text-3xl font-extrabold text-darkSlate tracking-tight">Create Event</h1>
                <p class="text-slateGray text-sm max-w-xl">Add a new training module, configure available capacities, and deploy schedules to the admin system calendar.</p>
            </div>
        </section>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-crimson rounded-2xl p-5 text-sm shadow-sm space-y-2">
                <p class="font-bold tracking-wide uppercase text-xs">Validation Warnings</p>
                <ul class="list-disc pl-5 space-y-1 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-white">
                <h2 class="text-lg font-bold text-darkSlate">Event Parameters</h2>
                <p class="text-sm text-slateGray">Complete the listing definitions below to build the entry.</p>
            </div>

            <div class="p-6 sm:p-8 bg-white">
                <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-5">
                    @csrf 
                    
                    @include('admin.events._form', ['buttonText' => 'Create Event'])
                    
                </form>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-gray-100 py-6 text-center text-xs text-slateGray mt-12">
        &copy; 2026 Training Management System. All rights reserved.
    </footer>

</body>
</html>