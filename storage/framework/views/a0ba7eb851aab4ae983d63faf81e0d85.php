<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | Manage Seminar Track</title>
    <link class="icon" type="image/png" href="<?php echo e(asset('images/logo.png')); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                        slateGray: '#5B7582',
                        softMutedTeal: '#4F9DA6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900 min-h-screen flex flex-col justify-between">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Global Seminar App Logo" class="h-9 w-auto object-contain">
                    <span class="text-2xl font-black tracking-wider text-deepOcean">TMS WORKSPACE</span>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="<?php echo e(route('client.seminars.index')); ?>" class="text-xs font-bold text-deepOcean border border-deepOcean hover:bg-iceBlue px-4 py-2 rounded-xl transition">
                        &larr; Exit Workspace
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <?php if(session('success')): ?>
        <div id="flash-notification" class="max-w-4xl mx-auto mt-6 px-4 w-full">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs px-4 py-3 rounded-xl flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                    <span><?php echo e(session('success')); ?></span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="border-b border-gray-50 pb-3">
                    <h2 class="text-sm font-black uppercase text-darkSlate tracking-wider">Modify Track Blueprint</h2>
                    <p class="text-[11px] text-slateGray leading-relaxed">Update overall title descriptions, category flags, or attendee boundaries.</p>
                </div>

                <form action="<?php echo e(route('client.seminars.update', $seminar->event_id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="space-y-1">
                        <label class="text-[11px] font-black uppercase tracking-wider text-darkSlate">Seminar Title</label>
                        <input type="text" name="title" value="<?php echo e(old('title', $seminar->title)); ?>" required class="w-full text-xs bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:border-deepOcean">
                    </div>

                    <div class="space-y-1">
                        <label class="text-[11px] font-black uppercase tracking-wider text-darkSlate">Syllabus Context</label>
                        <textarea name="description" rows="4" required class="w-full text-xs bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:border-deepOcean resize-none"><?php echo e(old('description', $seminar->description)); ?></textarea>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[11px] font-black uppercase tracking-wider text-darkSlate">Seminar Category Group</label>
                        <select name="category" required class="w-full text-xs bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:border-deepOcean">
                            <option value="Technical" <?php echo e(old('category', $seminar->category) == 'Technical' ? 'selected' : ''); ?>>Technical Programs</option>
                            <option value="Management" <?php echo e(old('category', $seminar->category) == 'Management' ? 'selected' : ''); ?>>Business & Management</option>
                            <option value="Development" <?php echo e(old('category', $seminar->category) == 'Development' ? 'selected' : ''); ?>>Syllabus Development</option>
                            <option value="Certification" <?php echo e(old('category', $seminar->category) == 'Certification' ? 'selected' : ''); ?>>Certifications</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label class="text-[11px] font-black uppercase tracking-wider text-darkSlate">Total Seats</label>
                            <input type="number" name="capacity" value="<?php echo e(old('capacity', $seminar->capacity)); ?>" required min="1" class="w-full text-xs bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:border-deepOcean">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[11px] font-black uppercase tracking-wider text-darkSlate">Track Status</label>
                            <select name="status" class="w-full text-xs bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:border-deepOcean">
                                <option value="upcoming" <?php echo e(old('status', $seminar->status) == 'upcoming' ? 'selected' : ''); ?>>Upcoming</option>
                                <option value="ongoing" <?php echo e(old('status', $seminar->status) == 'ongoing' ? 'selected' : ''); ?>>Ongoing</option>
                                <option value="completed" <?php echo e(old('status', $seminar->status) == 'completed' ? 'selected' : ''); ?>>Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[11px] font-black uppercase tracking-wider text-darkSlate">Update Banner</label>
                        <input type="file" name="image_path" class="w-full text-xs text-slateGray file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-iceBlue file:text-deepOcean">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-deepOcean hover:bg-softOrange text-xs font-bold text-white rounded-xl transition duration-150 shadow-xs">
                        Save Modification Changes
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-xs space-y-6">
                <div class="flex items-center justify-between border-b border-gray-50 pb-4">
                    <div>
                        <h2 class="text-sm font-black uppercase text-darkSlate tracking-wider">Timeline Sessions</h2>
                        <p class="text-[11px] text-slateGray leading-relaxed">Sequence chronological multi-day milestone workshops or lecture sessions linked to this event framework.</p>
                    </div>
                    <button type="button" onclick="toggleSessionModal(true)" class="text-xs bg-softOrange hover:bg-terracotta text-white font-bold px-4 py-2 rounded-xl shadow-xs transition flex items-center gap-1.5">
                        <i class="fa-solid fa-plus text-[10px]"></i> Add Session
                    </button>
                </div>

                <?php if($seminar->sessions->isEmpty()): ?>
                    <div class="text-center py-12 border border-dashed border-gray-100 rounded-2xl bg-gray-50/30 space-y-2">
                        <i class="fa-regular fa-calendar-minus text-slateGray/40 text-3xl"></i>
                        <span class="block text-xs font-bold text-slateGray">No custom milestones mapped out yet.</span>
                        <p class="text-[10px] text-slateGray/80 max-w-xs mx-auto">Click 'Add Session' to sequence key dates, standard time loops, room arrangements, and speaker locations.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-gray-100 text-slateGray font-bold">
                                    <th class="pb-3 pl-2">Session Title</th>
                                    <th class="pb-3">Location / Room</th>
                                    <th class="pb-3">Start Matrix</th>
                                    <th class="pb-3 pr-2">End Matrix</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-darkSlate font-medium">
                                <?php $__currentLoopData = $seminar->sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-gray-50/50 transition duration-100">
                                        <td class="py-3 pl-2 font-bold text-deepOcean"><?php echo e($session->session_title); ?></td>
                                        <td class="py-3 text-slateGray"><i class="fa-solid fa-location-dot text-[10px] mr-1 text-softMutedTeal"></i><?php echo e($session->location); ?></td>
                                        <td class="py-3 font-semibold"><?php echo e(\Carbon\Carbon::parse($session->start_date)->format('M d, Y | g:i A')); ?></td>
                                        <td class="py-3 font-semibold pr-2"><?php echo e(\Carbon\Carbon::parse($session->end_date)->format('M d, Y | g:i A')); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <div id="sessionModal" class="fixed inset-0 z-50 hidden bg-darkSlate/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white border border-gray-100 rounded-2xl w-full max-w-md p-6 shadow-xl space-y-4">
            <div class="border-b border-gray-50 pb-2">
                <h3 class="text-sm font-black text-darkSlate uppercase tracking-wider">Append Session Entry</h3>
            </div>
            <form action="<?php echo e(route('client.seminars.storeSession', $seminar->event_id)); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div class="space-y-1">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slateGray">Session Lecture Label</label>
                    <input type="text" name="session_title" required placeholder="e.g., Opening Plenary & Architecture Overview" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs outline-none focus:border-deepOcean">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slateGray">Location Designation</label>
                    <input type="text" name="location" required placeholder="e.g., Amphitheater Hall B" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs outline-none focus:border-deepOcean">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slateGray">Starts At</label>
                        <input type="datetime-local" name="start_date" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs outline-none transition">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slateGray">Ends At</label>
                        <input type="datetime-local" name="end_date" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs outline-none transition">
                    </div>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="toggleSessionModal(false)" class="px-4 py-2 text-xs font-bold text-slateGray bg-gray-100 rounded-lg">Cancel</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-softOrange rounded-lg hover:bg-terracotta">Create Session</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-100 py-6 text-center text-xs text-slateGray">
        &copy; 2026 Training Management System. All rights reserved.
    </footer>

    <script>
        function toggleSessionModal(show) {
            const modal = document.getElementById('sessionModal');
            if (show) {
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const notification = document.getElementById('flash-notification');
            if (notification) {
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 4000);
            }
        });
    </script>
</body>
</html><?php /**PATH C:\Users\user\Downloads\tms-management-system\resources\views/client/manage.blade.php ENDPATH**/ ?>