<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | Create Seminar Event</title>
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
<body class="bg-gray-50 font-sans antialiased text-gray-900 min-h-screen flex flex-col">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Global Seminar App Logo" class="h-9 w-auto object-contain">
                    <span class="text-2xl font-black tracking-wider text-deepOcean">TMS SYSTEM</span>
                </div>
                <div class="flex items-center space-x-6">
                    <span class="text-sm font-bold text-darkSlate hidden sm:inline">
                        <?php echo e(Auth::user() ? Auth::user()->first_name . ' ' . Auth::user()->last_name : 'Instructor'); ?>

                    </span>
                    <a href="<?php echo e(route('client.seminars.index')); ?>" class="text-xs font-bold text-deepOcean border border-deepOcean hover:bg-iceBlue px-4 py-2 rounded-xl transition duration-150">
                        &larr; Back to Portal
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full">
        <form action="<?php echo e(route('client.seminars.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            
            <div class="bg-white border border-gray-100 rounded-2xl p-6 md:p-8 shadow-xs space-y-6">
                
                <div class="border-b border-gray-100 pb-4 space-y-1">
                    <h1 class="text-xl font-black text-darkSlate tracking-tight">Create New Seminar Track</h1>
                    <p class="text-xs text-slateGray leading-relaxed">Fill out the administrative structure details below to publish your upcoming syllabus and reserve hall rooms.</p>
                </div>

                <?php if($errors->any()): ?>
                    <div class="bg-red-50 border border-red-200 text-red-800 text-xs px-4 py-3 rounded-xl">
                        <strong class="font-bold">Please check your inputs:</strong>
                        <ul class="mt-1 list-disc list-inside space-y-0.5">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="space-y-4">
                    
                    <div class="space-y-1">
                        <label for="title" class="text-xs font-black uppercase text-darkSlate tracking-wider">Seminar Title</label>
                        <input type="text" name="title" id="title" value="<?php echo e(old('title')); ?>" required placeholder="e.g., Advanced Project Management Frameworks" class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-deepOcean transition duration-150">
                    </div>

                    <div class="space-y-1">
                        <label for="description" class="text-xs font-black uppercase text-darkSlate tracking-wider">Syllabus Description</label>
                        <textarea name="description" id="description" rows="5" required placeholder="Outline your seminar milestones, training objectives, and track breakdown context here..." class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-deepOcean transition duration-150 resize-y"><?php echo e(old('description')); ?></textarea>
                    </div>

                    <div class="space-y-1">
                        <label for="category" class="text-xs font-black uppercase text-darkSlate tracking-wider">Seminar Category Group</label>
                        <select name="category" id="category" required class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-deepOcean transition duration-150">
                            <option value="Technical" <?php echo e(old('category') == 'Technical' ? 'selected' : ''); ?>>Technical Programs</option>
                            <option value="Management" <?php echo e(old('category') == 'Management' ? 'selected' : ''); ?>>Business & Management</option>
                            <option value="Development" <?php echo e(old('category') == 'Development' ? 'selected' : ''); ?>>Syllabus Development</option>
                            <option value="Certification" <?php echo e(old('category') == 'Certification' ? 'selected' : ''); ?>>Certifications</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label for="capacity" class="text-xs font-black uppercase text-darkSlate tracking-wider">Maximum Attendee Seats</label>
                            <input type="number" name="capacity" id="capacity" value="<?php echo e(old('capacity', 45)); ?>" required min="1" class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-deepOcean transition duration-150">
                        </div>

                        <div class="space-y-1">
                            <label for="status" class="text-xs font-black uppercase text-darkSlate tracking-wider">Initial Track Status</label>
                            <select name="status" id="status" class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-deepOcean transition duration-150">
                                <option value="upcoming" <?php echo e(old('status') == 'upcoming' ? 'selected' : ''); ?>>Upcoming Track (Open Enrollment)</option>
                                <option value="ongoing" <?php echo e(old('status') == 'ongoing' ? 'selected' : ''); ?>>Ongoing Live Track</option>
                                <option value="completed" <?php echo e(old('status') == 'completed' ? 'selected' : ''); ?>>Archived / Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="border border-dashed border-gray-200 rounded-2xl p-5 bg-gray-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <span class="text-xs font-black text-darkSlate block uppercase tracking-wider">Banner Display Image</span>
                            <span class="text-[11px] text-slateGray block">JPEG, PNG, WEBP formats allowed (Max: 5MB). Leave blank to load fallback logo placeholder.</span>
                        </div>
                        <input type="file" name="image_path" id="image_path" class="text-xs text-slateGray file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-iceBlue file:text-deepOcean hover:file:bg-deepOcean hover:file:text-white file:transition-all file:duration-150">
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="space-y-0.5">
                                <span class="text-xs font-bold text-darkSlate block">Require Seat Approval</span>
                                <span class="text-[10px] text-slateGray block">Manually approve user slots inside the workspace panel dashboard before confirming registration tickets.</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer select-none">
                                <input type="checkbox" name="require_approval" value="1" class="sr-only peer">
                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-deepOcean"></div>
                            </label>
                        </div>
                    </div>

                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <a href="<?php echo e(route('client.seminars.index')); ?>" class="px-5 py-3 text-xs font-bold text-slateGray hover:text-darkSlate bg-gray-100 hover:bg-gray-200 rounded-xl transition duration-200">
                        Discard Draft
                    </a>
                    <button type="submit" class="px-7 py-3 text-xs font-bold text-white bg-deepOcean hover:bg-softOrange rounded-xl shadow-xs hover:shadow-sm transition duration-200 transform active:scale-98">
                        Save and Publish Track
                    </button>
                </div>

            </div>
        </form>
    </main>

    <footer class="bg-white border-t border-gray-100 py-6 text-center text-xs text-slateGray">
        &copy; 2026 Training Management System. All rights reserved.
    </footer>
</body>
</html><?php /**PATH C:\Users\user\Downloads\tms-management-system\resources\views/client/addEvent.blade.php ENDPATH**/ ?>