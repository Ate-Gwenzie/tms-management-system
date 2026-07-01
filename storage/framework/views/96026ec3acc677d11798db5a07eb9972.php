<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | Training & Seminar Portal</title>
    <link class="icon" type="image/png" href="<?php echo e(url('images/logo.png')); ?>">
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
<body class="bg-gray-50 font-sans antialiased text-gray-900 min-h-screen flex flex-col justify-between relative">

    <a href="<?php echo e(route('client.seminars.create')); ?>" class="md:hidden fixed bottom-6 right-6 z-50 flex items-center gap-2 bg-gray-900/95 backdrop-blur-xs text-white text-sm font-bold px-5 py-3.5 rounded-2xl shadow-xl border border-gray-800 transition duration-200 active:scale-95">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span>Create Event</span>
    </a>

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <img src="<?php echo e(url('images/logo.png')); ?>" alt="Global Seminar App Logo" class="h-9 w-auto object-contain">
                    <span class="text-2xl font-black tracking-wider text-deepOcean">TMS SYSTEM</span>
                </div>
                
                <div class="flex items-center space-x-6">
                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-sm font-bold text-darkSlate">
                            <?php echo e(Auth::user() ? Auth::user()->first_name . ' ' . Auth::user()->last_name : 'Client Attendee'); ?>

                        </span>
                        <span class="text-xs font-semibold tracking-wider uppercase text-softMutedTeal">
                            Portal Access
                        </span>
                    </div>

                    <form action="/logout" method="POST" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-xs font-bold text-crimson hover:text-white border border-crimson hover:bg-crimson px-3 py-1.5 rounded-lg transition duration-200">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-grow w-full space-y-8">
        
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-1.5">
                <span class="inline-flex items-center text-xs font-bold tracking-wider text-deepOcean uppercase bg-iceBlue px-2.5 py-1 rounded-md">
                    Attendee Dashboard
                </span>
                <h1 class="text-2xl font-extrabold text-darkSlate tracking-tight">
                    Available Training & Seminars
                </h1>
                <p class="text-slateGray text-xs sm:text-sm leading-relaxed">
                    Select a seminar track below to view schedule specifics, access your tracking certificates, and reserve your registration seat.
                </p>
            </div>
            
            <div class="shrink-0 flex items-center gap-4 self-start md:self-auto justify-between md:justify-end w-full md:w-auto">
                <a href="<?php echo e(route('client.seminars.create')); ?>" class="hidden md:inline-flex items-center gap-2 bg-deepOcean hover:bg-softOrange text-white text-xs font-bold px-5 py-3 rounded-xl shadow-xs hover:shadow-sm transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Create Event</span>
                </a>

                <div id="track-count-container" class="hidden bg-gray-50 border border-gray-200 px-5 py-3 rounded-xl text-center min-w-[100px]">
                    <span id="track-count" class="block text-xl font-black text-deepOcean">
                        <?php echo e($seminars->where('instructor_id', Auth::user() ? Auth::user()->user_id : 0)->count()); ?>

                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slateGray">Active Tracks</span>
                </div>
            </div>
        </div>

        <form action="<?php echo e(route('client.seminars.index')); ?>" method="GET" class="bg-white border border-gray-100 p-4 rounded-2xl shadow-xs grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="relative">
                <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" placeholder="Search by event keywords..." class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 pl-10 focus:outline-none focus:border-deepOcean transition duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3.5 top-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <div>
                <select name="category" class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-deepOcean transition duration-150">
                    <option value="">Browse By Category (All)</option>
                    <option value="Technical" <?php echo e(($category ?? '') == 'Technical' ? 'selected' : ''); ?>>Technical Programs</option>
                    <option value="Management" <?php echo e(($category ?? '') == 'Management' ? 'selected' : ''); ?>>Business & Management</option>
                    <option value="Development" <?php echo e(($category ?? '') == 'Development' ? 'selected' : ''); ?>>Syllabus Development</option>
                    <option value="Certification" <?php echo e(($category ?? '') == 'Certification' ? 'selected' : ''); ?>>Certifications</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-grow bg-deepOcean hover:bg-darkSlate text-white text-xs font-bold rounded-xl transition duration-150 py-3">
                    Apply Filter
                </button>
                <?php if(!empty($search) || !empty($category)): ?>
                    <a href="<?php echo e(route('client.seminars.index')); ?>" class="px-4 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-xl flex items-center justify-center transition duration-150">
                        Clear
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <?php if(session('success')): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm px-4 py-3 rounded-xl shadow-xs">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="border-b border-gray-200">
            <nav class="flex space-x-6" aria-label="Tabs">
                <button id="tab-all" onclick="filterSeminars('all')" class="border-deepOcean text-deepOcean border-b-2 py-4 px-1 text-sm font-bold transition-all duration-150">
                    All Available Seminars
                </button>
                <button id="tab-my" onclick="filterSeminars('mine')" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 border-b-2 py-4 px-1 text-sm font-semibold transition-all duration-150">
                    My Created Events
                    <span class="ml-1.5 bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full font-bold">
                        <?php echo e($seminars->where('instructor_id', Auth::user() ? Auth::user()->user_id : 0)->count()); ?>

                    </span>
                </button>
            </nav>
        </div>

        <div id="seminars-container" class="space-y-10">
            
            <div id="your-events-section" class="space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-black bg-deepOcean text-white px-2.5 py-1 rounded-md uppercase tracking-wider">Your Events</span>
                    </div>
                    <a href="<?php echo e(route('client.seminars.joined')); ?>" class="text-xs font-bold text-deepOcean hover:text-softOrange flex items-center gap-1 transition duration-150">
                        <span>View All</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                
                <div id="your-events-grid" class="grid grid-cols-1 gap-6">
                    <?php $joinedCount = 0; ?>
                    <?php $__currentLoopData = $seminars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seminar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!empty($seminar->isEnrolled)): ?>
                            <?php $joinedCount++; ?>
                            <div class="seminar-card bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden hover:shadow-md transition-all duration-300 flex flex-col md:flex-row group"
                                 data-host-id="<?php echo e($seminar->instructor_id); ?>" 
                                 data-current-user-id="<?php echo e(Auth::user() ? Auth::user()->user_id : ''); ?>"
                                 data-enrolled="true">
                                
                                <div class="relative w-full md:w-72 h-48 md:h-auto bg-gray-100 shrink-0 overflow-hidden flex items-center justify-center">
                                    <?php if(!empty($seminar->image_path)): ?>
                                        <img src="<?php echo e(url($seminar->image_path)); ?>" alt="<?php echo e($seminar->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    <?php else: ?>
                                        <img src="<?php echo e(url('images/logo.png')); ?>" alt="Default Seminar Logo" class="w-full h-full object-contain p-8 group-hover:scale-105 transition duration-300">
                                    <?php endif; ?>
                                </div>

                                <div class="p-6 flex flex-col justify-between flex-grow space-y-4">
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="inline-flex items-center text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                                                Enrolled
                                            </span>
                                            <div class="text-[11px] font-medium text-slateGray">
                                                Max Capacity: <span class="font-bold text-darkSlate"><?php echo e($seminar->capacity ?? '45'); ?> slots</span>
                                            </div>
                                        </div>
                                        <h3 class="text-lg font-bold text-darkSlate group-hover:text-deepOcean transition duration-200">
                                            <?php echo e($seminar->title); ?>

                                        </h3>
                                        <p class="text-xs text-slateGray line-clamp-2">
                                            <?php echo e($seminar->description ?? 'No syllabus description available.'); ?>

                                        </p>
                                    </div>

                                    <div class="pt-3 border-t border-gray-50 flex items-center justify-between">
                                        <span class="text-xs font-extrabold text-deepOcean">Main Hall / Live Stream</span>
                                        <a href="<?php echo e(route('client.sessions', $seminar->event_id)); ?>" class="bg-deepOcean hover:bg-softOrange text-white text-xs font-bold px-5 py-2.5 rounded-xl transition duration-200">
                                            View Sessions &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($joinedCount === 0): ?>
                        <p class="text-sm text-slateGray italic bg-white p-4 rounded-xl border border-gray-100">You haven't registered for any seminar tracks yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div id="just-for-you-section" class="space-y-4">
                <div class="flex items-center gap-3 border-b border-gray-100 pb-2">
                    <span id="just-for-you-badge" class="text-xs font-black bg-softOrange text-white px-2.5 py-1 rounded-md uppercase tracking-wider">Just For You</span>
                </div>

                <div id="just-for-you-grid" class="grid grid-cols-1 gap-6">
                    <?php $__empty_1 = true; $__currentLoopData = $seminars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seminar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="seminar-card general-track bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden hover:shadow-md transition-all duration-300 flex flex-col md:flex-row group"
                             data-host-id="<?php echo e($seminar->instructor_id); ?>" 
                             data-current-user-id="<?php echo e(Auth::user() ? Auth::user()->user_id : ''); ?>">
                            
                            <div class="relative w-full md:w-72 h-48 md:h-auto bg-gray-100 shrink-0 overflow-hidden flex items-center justify-center">
                                <?php if(!empty($seminar->image_path)): ?>
                                    <img src="<?php echo e(url($seminar->image_path)); ?>" alt="<?php echo e($seminar->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <?php else: ?>
                                    <img src="<?php echo e(url('images/logo.png')); ?>" alt="Default Seminar Logo" class="w-full h-full object-contain p-8 group-hover:scale-105 transition duration-300">
                                <?php endif; ?>
                            </div>

                            <div class="p-6 flex flex-col justify-between flex-grow space-y-4 md:space-y-0">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> <?php echo e(ucfirst($seminar->status ?? 'upcoming')); ?>

                                            </span>
                                            <?php if(!empty($seminar->isEnrolled)): ?>
                                                <span class="inline-flex items-center text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                                                    Enrolled
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-[11px] font-medium text-slateGray">
                                            Max Capacity: <span class="font-bold text-darkSlate bg-gray-50 border border-gray-200 px-1.5 py-0.5 rounded ml-0.5"><?php echo e($seminar->capacity ?? '45'); ?> slots</span>
                                        </div>
                                    </div>

                                    <h3 class="text-lg font-bold text-darkSlate tracking-tight group-hover:text-deepOcean transition duration-200">
                                        <?php echo e($seminar->title); ?>

                                    </h3>

                                    <p class="text-xs text-slateGray leading-relaxed line-clamp-2">
                                        <?php echo e($seminar->description ?? 'No training details or syllabus descriptions available.'); ?>

                                    </p>
                                </div>

                                <div class="pt-4 md:pt-3 border-t border-gray-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-4 text-xs">
                                        <div class="flex flex-col">
                                            <span class="text-[9px] font-bold uppercase tracking-wider text-slateGray">Access Tier</span>
                                            <span class="text-xs font-extrabold text-darkSlate">Verified Account</span>
                                        </div>
                                        <div class="h-6 w-px bg-gray-200"></div>
                                        <div class="flex flex-col">
                                            <span class="text-[9px] font-bold uppercase tracking-wider text-slateGray">Location</span>
                                            <span class="text-xs font-extrabold text-deepOcean">Main Hall / Live Stream</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center gap-2 w-full sm:w-auto">
                                        <?php if(Auth::check() && Auth::user()->user_id === $seminar->instructor_id): ?>
                                            <a href="<?php echo e(route('client.seminars.manage', $seminar->event_id)); ?>" 
                                               class="w-1/2 sm:w-auto inline-flex items-center justify-center border border-deepOcean text-deepOcean hover:bg-iceBlue text-xs font-bold px-4 py-2.5 rounded-xl transition duration-200 text-center">
                                                Manage
                                            </a>
                                        <?php endif; ?>

                                        <a href="<?php echo e(route('client.sessions', $seminar->event_id)); ?>" 
                                           class="flex-grow sm:flex-none inline-flex items-center justify-center bg-deepOcean hover:bg-softOrange text-white text-xs font-bold px-5 py-2.5 rounded-xl transition duration-200 text-center">
                                            View Sessions &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div id="no-seminars-fallback" class="text-center py-16 bg-white border border-gray-100 rounded-2xl shadow-xs max-w-xl mx-auto w-full space-y-4">
                            <div class="h-12 w-12 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center mx-auto text-xl font-bold">!</div>
                            <h4 class="text-lg font-bold text-darkSlate">No Active Seminars Found</h4>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div id="mine-empty-fallback" class="hidden text-center py-16 bg-white border border-gray-100 rounded-2xl shadow-xs max-w-xl mx-auto w-full space-y-4">
                <div class="h-12 w-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center mx-auto text-xl font-bold">i</div>
                <div class="space-y-1">
                    <h4 class="text-lg font-bold text-darkSlate">You Haven't Created Events</h4>
                    <p class="text-sm text-slateGray max-w-sm mx-auto px-4">Any training tracks you host will appear directly inside this filter layout.</p>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-6 text-center text-xs text-slateGray">
        &copy; 2026 Training Management System. All rights reserved.
    </footer>

    <script>
        function filterSeminars(mode) {
            const yourEventsSection = document.getElementById('your-events-section');
            const generalCards = document.querySelectorAll('.general-track');
            const tabAll = document.getElementById('tab-all');
            const tabMy = document.getElementById('tab-my');
            const mineFallback = document.getElementById('mine-empty-fallback');
            const trackerCount = document.getElementById('track-count');
            const countContainer = document.getElementById('track-count-container');
            const justForYouBadge = document.getElementById('just-for-you-badge');
            
            let visibleCount = 0;

            if (mode === 'all') {
                tabAll.className = "border-deepOcean text-deepOcean border-b-2 py-4 px-1 text-sm font-bold transition-all duration-150";
                tabMy.className = "border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 border-b-2 py-4 px-1 text-sm font-semibold transition-all duration-150";
                
                if (countContainer) countContainer.classList.add('hidden');
                if (yourEventsSection) yourEventsSection.classList.remove('hidden');
                
                if (justForYouBadge) {
                    justForYouBadge.innerText = "Just For You";
                    justForYouBadge.className = "text-xs font-black bg-softOrange text-white px-2.5 py-1 rounded-md uppercase tracking-wider";
                }

                generalCards.forEach(card => {
                    card.style.display = 'flex';
                });
                mineFallback.classList.add('hidden');
            } else {
                tabMy.className = "border-deepOcean text-deepOcean border-b-2 py-4 px-1 text-sm font-bold transition-all duration-150";
                tabAll.className = "border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 border-b-2 py-4 px-1 text-sm font-semibold transition-all duration-150";
                
                if (countContainer) countContainer.classList.remove('hidden');
                if (yourEventsSection) yourEventsSection.classList.add('hidden'); 
                
                if (justForYouBadge) {
                    justForYouBadge.innerText = "My Created Workspace Tracks";
                    justForYouBadge.className = "text-xs font-black bg-deepOcean text-white px-2.5 py-1 rounded-md uppercase tracking-wider";
                }

                generalCards.forEach(card => {
                    const hostId = card.getAttribute('data-host-id');
                    const currentUserId = card.getAttribute('data-current-user-id');
                    
                    if (hostId && currentUserId && hostId == currentUserId) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (visibleCount === 0) {
                    mineFallback.classList.remove('hidden');
                } else {
                    mineFallback.classList.add('hidden');
                }
            }

            if(trackerCount) {
                trackerCount.innerText = visibleCount;
            }
        }
    </script>
</body>
</html><?php /**PATH C:\Users\user\Downloads\tms-management-system\resources\views/client/seminars.blade.php ENDPATH**/ ?>