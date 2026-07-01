<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Host Portal | TMS</title>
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
<body class="bg-gray-50 font-sans antialiased text-gray-900 min-h-screen flex flex-col relative">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm backdrop-blur-md bg-white/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <span class="text-xl font-black tracking-wider text-deepOcean">TSM PORTAL</span>
                    <span class="bg-orange-50 text-softOrange text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">Host Mode</span>
                </div>
                
                <div class="flex items-center space-x-4 sm:space-x-6">
                    <button type="button" onclick="openNotificationModal()" class="relative p-2 text-slateGray hover:text-darkSlate hover:bg-gray-50 rounded-xl transition duration-200 focus:outline-none">
                        <span class="sr-only">View notifications</span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    </button>

                    <span class="h-4 w-px bg-gray-200"></span>
                    
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-iceBlue flex items-center justify-center font-bold text-deepOcean text-xs border border-deepOcean/10">H</div>
                        <span class="text-sm font-medium text-darkSlate hidden sm:inline">Seminar Host</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white border-b border-gray-100 py-10 relative overflow-hidden">
        <div class="absolute inset-y-0 right-0 w-1/3 bg-gradient-to-l from-iceBlue/20 to-transparent pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <h1 class="text-3xl font-black text-darkSlate tracking-tight sm:text-4xl">Host Management Workspace</h1>
            <p class="text-sm text-slateGray mt-2 max-w-2xl leading-relaxed">Coordinate your live events, technical session tracking indexes, and digital handouts smoothly through your administrative core utility options.</p>
        </div>
    </header>

    <!-- Main Workspace Content Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-grow w-full space-y-8">
        
        <!-- Live Statistical Summary Panel Dashboard -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            
            <!-- Assigned Events Count Card -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="p-3 bg-orange-50 text-softOrange rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-bold text-slateGray uppercase tracking-wider">Assigned Events</span>
                    <!-- You can swap this with dynamic variables like {{ $eventsCount }} later -->
                    <span class="text-2xl font-black text-darkSlate">12</span>
                </div>
            </div>

            <!-- Total Active Participants Card -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="p-3 bg-teal-50 text-softMutedTeal rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-bold text-slateGray uppercase tracking-wider">Total Enrolled</span>
                    <!-- You can swap this with dynamic variables like {{ $participantCount }} later -->
                    <span class="text-2xl font-black text-darkSlate">438</span>
                </div>
            </div>

            <!-- Active Sessions Meter Card -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="p-3 bg-blue-50 text-deepOcean rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-bold text-slateGray uppercase tracking-wider">Live Status</span>
                    <span class="text-base font-bold text-emerald-600 flex items-center gap-1 mt-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> 3 Running
                    </span>
                </div>
            </div>

            <!-- Material Handouts Count Card -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="p-3 bg-gray-50 text-slateGray rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-bold text-slateGray uppercase tracking-wider">Material Assets</span>
                    <span class="text-2xl font-black text-darkSlate">24 Docs</span>
                </div>
            </div>

        </section>

        <!-- Main Workspace Action Grid Links -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <a href="{{ route('portal.materials') }}" 
               class="group block w-full bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-xl hover:border-softMutedTeal hover:-translate-y-1 transition-all duration-300 text-left cursor-pointer flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-3">
                        <div class="flex items-center gap-2.5 font-bold text-darkSlate text-sm">
                            <div class="p-2 bg-orange-50 rounded-xl group-hover:bg-softOrange group-hover:text-white transition duration-300 text-softOrange">
                                <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                </svg>
                            </div>
                            <span class="text-base tracking-tight">Manage Materials</span>
                        </div>
                        <span class="text-[10px] bg-gray-100 px-2 py-0.5 rounded font-bold uppercase tracking-wider text-slateGray pointer-events-none">CRUD</span>
                    </div>
                    <p class="text-xs text-slateGray leading-relaxed mb-6 pointer-events-none">
                        Upload dynamic presentation charts, comprehensive system technical reference manuals, or live code deployment guidelines.
                    </p>
                </div>
                <div class="flex gap-2 pt-2 border-t border-gray-50 mt-auto">
                    <span class="text-[10px] uppercase tracking-wider bg-deepOcean text-white px-3 py-1.5 rounded-lg font-bold group-hover:bg-softMutedTeal transition pointer-events-none">Add New</span>
                    <span class="text-[10px] uppercase tracking-wider border border-gray-200 text-slateGray px-3 py-1.5 rounded-lg font-bold group-hover:bg-gray-50 transition pointer-events-none">Modify</span>
                </div>
            </a>

            <a href="{{ route('portal.tracks') }}" 
               class="group block w-full bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-xl hover:border-softMutedTeal hover:-translate-y-1 transition-all duration-300 text-left cursor-pointer flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-3">
                        <div class="flex items-center gap-2.5 font-bold text-darkSlate text-sm">
                            <div class="p-2 bg-emerald-50 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition duration-300 text-emerald-600">
                                <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-base tracking-tight">Track Sessions</span>
                        </div>
                        <span class="text-[10px] bg-emerald-100 px-2 py-0.5 rounded font-black uppercase tracking-wider text-emerald-700 animate-pulse pointer-events-none">Live</span>
                    </div>
                    <p class="text-xs text-slateGray leading-relaxed mb-6 pointer-events-none">
                        Monitor active event registrations, schedule time blocks, control incoming user queues, and update virtual gate status indexes.
                    </p>
                </div>
                <div class="pt-3 border-t border-gray-50 mt-auto">
                    <span class="text-xs text-deepOcean font-bold group-hover:text-softOrange transition duration-200 flex items-center gap-1">
                        View Active Tracks <span class="group-hover:translate-x-1 transition-transform duration-200">&rarr;</span>
                    </span>
                </div>
            </a>

            <a href="{{ route('portal.certificates') }}" 
               class="group block w-full bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-xl hover:border-softMutedTeal hover:-translate-y-1 transition-all duration-300 text-left cursor-pointer flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-3">
                        <div class="flex items-center gap-2.5 font-bold text-darkSlate text-sm">
                            <div class="p-2 bg-blue-50 rounded-xl group-hover:bg-deepOcean group-hover:text-white transition duration-300 text-deepOcean">
                                <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z"></path>
                                </svg>
                            </div>
                            <span class="text-base tracking-tight">Issue Certificates</span>
                        </div>
                        <span class="text-[10px] bg-gray-100 px-2 py-0.5 rounded font-bold uppercase tracking-wider text-slateGray pointer-events-none">Auto</span>
                    </div>
                    <p class="text-xs text-slateGray leading-relaxed mb-6 pointer-events-none">
                        Review individual tracking metrics, track module completion percentages, and issue high-resolution digital credentials.
                    </p>
                </div>
                <div class="pt-3 border-t border-gray-50 mt-auto">
                    <span class="text-xs text-deepOcean font-bold group-hover:text-softOrange transition duration-200 flex items-center gap-1">
                        Manage Signatures <span class="group-hover:translate-x-1 transition-transform duration-200">&rarr;</span>
                    </span>
                </div>
            </a>

        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-6 text-center text-xs text-slateGray tracking-wide mt-auto">
        &copy; 2026 Training Management System (TMS Admin Panel). All administrative engine cores are operational.
    </footer>

    <!-- Notification Modal Block Code remains perfectly preserved below -->
    <div id="notificationModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div onclick="closeNotificationModal()" class="fixed inset-0 bg-darkSlate/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-black text-darkSlate" id="modal-title">Live Workspace Alerts</h3>
                        <p class="text-xs text-slateGray mt-0.5">Real-time status logs stream notifications for ongoing activities.</p>
                    </div>
                    <button onclick="closeNotificationModal()" class="text-slateGray hover:text-darkSlate p-1 rounded-lg hover:bg-gray-50 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="p-8 text-center bg-white">
                    <div class="w-12 h-12 bg-gray-50 text-slateGray/40 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-4m-8 0H4"></path>
                        </svg>
                    </div>
                    <h4 class="text-sm font-bold text-darkSlate mb-0.5">All Caught Up!</h4>
                    <p class="text-xs text-slateGray max-w-xs mx-auto leading-relaxed">There are no incoming notifications or workspace alerts to display right now.</p>
                </div>
                <div class="bg-gray-50 px-6 py-3.5 text-right border-t border-gray-100 flex justify-end">
                    <button type="button" onclick="closeNotificationModal()" class="bg-deepOcean text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-softMutedTeal transition shadow-sm">
                        Dismiss Panel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const notificationModal = document.getElementById('notificationModal');
        function openNotificationModal() {
            notificationModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
        function closeNotificationModal() {
            notificationModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !notificationModal.classList.contains('hidden')) {
                closeNotificationModal();
            }
        });
    </script>
</body>
</html>