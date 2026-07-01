<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | My Enrolled Seminars</title>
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
                    Personal Schedule
                </span>
                <h1 class="text-2xl font-extrabold text-darkSlate tracking-tight">
                    Your Registered Events
                </h1>
                <p class="text-slateGray text-xs sm:text-sm leading-relaxed">
                    Review and search through all training tracks you have joined or registered for.
                </p>
            </div>
            
            <div class="shrink-0">
                <a href="<?php echo e(route('client.seminars.index')); ?>" class="inline-flex items-center gap-2 border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-xs font-bold px-5 py-3 rounded-xl shadow-xs transition duration-200">
                    &larr; Back to Main Dashboard
                </a>
            </div>
        </div>

        <form action="<?php echo e(route('client.seminars.joined')); ?>" method="GET" class="bg-white border border-gray-100 p-4 rounded-2xl shadow-xs flex flex-col sm:flex-row gap-4">
            <div class="relative flex-grow">
                <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" placeholder="Search my registered tracks..." class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 pl-10 focus:outline-none focus:border-deepOcean transition duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3.5 top-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <div class="flex gap-2 min-w-[180px]">
                <button type="submit" class="flex-grow bg-deepOcean hover:bg-darkSlate text-white text-xs font-bold rounded-xl transition duration-150 py-3 sm:py-0 px-6">
                    Search My Events
                </button>
                <?php if(!empty($search)): ?>
                    <a href="<?php echo e(route('client.seminars.joined')); ?>" class="px-4 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-xl flex items-center justify-center transition duration-150">
                        Clear
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="space-y-4">
            <div class="grid grid-cols-1 gap-6">
                <?php $__empty_1 = true; $__currentLoopData = $joinedSeminars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seminar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="seminar-card bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden hover:shadow-md transition-all duration-300 flex flex-col md:flex-row group">
                        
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
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-16 bg-white border border-gray-100 rounded-2xl shadow-xs max-w-xl mx-auto w-full space-y-4">
                        <div class="h-12 w-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center mx-auto text-xl font-bold">i</div>
                        <h4 class="text-lg font-bold text-darkSlate">No Registered Events Found</h4>
                        <p class="text-sm text-slateGray max-w-sm mx-auto px-4">
                            <?php if(!empty($search)): ?>
                                No registrations matched your keyword search parameters.
                            <?php else: ?>
                                You haven't registered for any seminar tracks yet. Go back to the dashboard to find available courses.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-6 text-center text-xs text-slateGray">
        &copy; 2026 Training Management System. All rights reserved.
    </footer>

</body>
</html><?php /**PATH C:\Users\user\Downloads\tms-management-system\resources\views/client/yourEvents.blade.php ENDPATH**/ ?>