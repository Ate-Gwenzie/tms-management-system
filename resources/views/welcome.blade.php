<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | Training Management System</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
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
<body class="bg-white font-sans antialiased text-gray-900 min-h-screen flex flex-col">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Global Seminar App Logo" class="h-9 w-auto object-contain">
                    <span class="text-2xl font-black tracking-wider text-deepOcean">TSM SYSTEM</span>
                </div>
                
                <div class="hidden md:flex items-center space-x-8 font-medium text-gray-600">
                   <button onclick="toggleSection('features')" class="hover:text-softMutedTeal transition duration-200 cursor-pointer text-sm font-semibold focus:outline-none">
    Features
</button>

<button onclick="toggleSection('about')" class="hover:text-softMutedTeal transition duration-200 cursor-pointer text-sm font-semibold focus:outline-none">
    About Us
</button>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-deepOcean transition">Log In</a>
                    <a href="{{ route('register') }}" class="text-sm font-semibold bg-softOrange text-white px-4 py-2 rounded-lg shadow-sm hover:bg-terracotta transition">Get Started</a>
                </div>
            </div>
        </div>
    </nav>

  <section id="features" class="hidden opacity-0 transition-opacity duration-500 py-20 bg-gray-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto space-y-3 mb-16">
            <h2 class="text-xs uppercase tracking-widest font-bold text-softOrange">What We Offer</h2>
            <p class="text-4xl font-extrabold text-darkSlate tracking-tight">Simple & Easy Tools</p>
            <p class="text-base text-slateGray">Everything you need to manage and attend training sessions smoothly.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
    <div class="bg-white border border-gray-100 border-l-4 border-l-softOrange rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 space-y-4 flex flex-col justify-between">
        <div class="space-y-3">
            <div class="text-softOrange">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-darkSlate">Easy Registration</h3>
            <p class="text-sm text-slateGray leading-relaxed">Look through all upcoming seminars and training classes, then quickly sign up to save your seat.</p>
        </div>
        <div class="pt-2 border-t border-gray-50 flex flex-wrap gap-1.5">
            <span class="text-[11px] font-medium bg-orange-50 text-softOrange px-2 py-0.5 rounded-md">One-Click Enrollment</span>
        </div>
    </div>

    <div class="bg-white border border-gray-100 border-l-4 border-l-deepOcean rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 space-y-4 flex flex-col justify-between">
        <div class="space-y-3">
            <div class="text-deepOcean">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-darkSlate">Manage Materials</h3>
            <p class="text-sm text-slateGray leading-relaxed">Hosts can effortlessly upload, update, or remove presentation files and helpful class resources.</p>
        </div>
        <div class="pt-2 border-t border-gray-50 flex flex-wrap gap-1.5">
            <span class="text-[11px] font-medium bg-iceBlue text-deepOcean px-2 py-0.5 rounded-md">Drag & Drop Upload</span>
        </div>
    </div>

    <div class="bg-white border border-gray-100 border-l-4 border-l-deepOcean rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 space-y-4 flex flex-col justify-between">
        <div class="space-y-3">
            <div class="text-deepOcean">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-darkSlate">Enrollment Requests</h3>
            <p class="text-sm text-slateGray leading-relaxed">Hosts can track incoming student sign-ups in real time and quickly click to approve them.</p>
        </div>
        <div class="pt-2 border-t border-gray-50 flex flex-wrap gap-1.5">
            <span class="text-[11px] font-medium bg-iceBlue text-deepOcean px-2 py-0.5 rounded-md">Instant Approval Toggle</span>
        </div>
    </div>

    <div class="bg-white border border-gray-100 border-l-4 border-l-softOrange rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 space-y-4 flex flex-col justify-between">
        <div class="space-y-3">
            <div class="text-softOrange">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-darkSlate">Digital Certificates</h3>
            <p class="text-sm text-slateGray leading-relaxed">Instantly view and download your official PDF certificates as soon as your training is complete.</p>
        </div>
        <div class="pt-2 border-t border-gray-50 flex flex-wrap gap-1.5">
            <span class="text-[11px] font-medium bg-orange-50 text-softOrange px-2 py-0.5 rounded-md">Auto PDF Generation</span>
        </div>
    </div>

    <div class="bg-white border border-gray-100 border-l-4 border-l-deepOcean rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 space-y-4 flex flex-col justify-between">
        <div class="space-y-3">
            <div class="text-deepOcean">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-darkSlate">Personal Dashboards</h3>
            <p class="text-sm text-slateGray leading-relaxed">Clean, separate tracking spaces tailored perfectly for students, hosts, and admins alike.</p>
        </div>
        <div class="pt-2 border-t border-gray-50 flex flex-wrap gap-1.5">
            <span class="text-[11px] font-medium bg-iceBlue text-deepOcean px-2 py-0.5 rounded-md">Role Switcher Panel</span>
        </div>
    </div>

    <div class="bg-white border border-gray-100 border-l-4 border-l-softOrange rounded-2xl p-6 shadow-sm hover:shadow-md transition duration-300 space-y-4 flex flex-col justify-between">
        <div class="space-y-3">
            <div class="text-softOrange">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-darkSlate">Secure Accounts</h3>
            <p class="text-sm text-slateGray leading-relaxed">Keep your information protected with secure accounts that make sure you only see what you need.</p>
        </div>
        <div class="pt-2 border-t border-gray-50 flex flex-wrap gap-1.5">
            <span class="text-[11px] font-medium bg-orange-50 text-softOrange px-2 py-0.5 rounded-md">Role Middleware Protect</span>
        </div>
    </div>
            
        </div>
    </div>
</section>

<section id="about" class="hidden opacity-0 transition-opacity duration-500 py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-sm font-bold text-softOrange uppercase tracking-widest mb-4">About the System</h2>
        <h3 class="text-3xl font-black text-darkSlate mb-6">Empowering Knowledge Exchange</h3>
        <p class="text-lg text-slateGray leading-relaxed">
            Our Training Management System (TMS) was engineered to streamline the entire seminar lifecycle—from participant registration to the final issuance of verified digital credentials. By providing intuitive tools for hosts and a seamless experience for learners, we empower organizations to focus on what truly matters: growth and innovation.
        </p>
    </div>
</section>

    <header class="relative bg-white overflow-hidden border-b border-gray-100 flex items-center flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center w-full">
            
            <div class="lg:col-span-5 space-y-6 text-left">
                <div class="inline-flex items-center gap-2 bg-orange-50 text-softOrange px-3 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
                    <span class="h-2 w-2 rounded-full bg-softOrange animate-pulse"></span>
                    v1.0 Core System Active
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-darkSlate tracking-tight leading-none">
                    Empower Innovation Through <span class="text-softOrange">Knowledge</span>
                </h1>
                
                <p class="text-base sm:text-lg text-slateGray leading-relaxed max-w-xl">
                    A streamlined management environment designed to coordinate multi-week professional training tracks and high-impact single-session technical symposia smoothly. Schedule modules, reserve seats, and track certifications all from a single dashboard.
                </p>
                
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ route('register') }}" class="px-6 py-3.5 bg-softOrange text-white font-bold text-sm rounded-xl shadow-md hover:bg-terracotta transition duration-200">
                        Get Started Now
                    </a>
                   <button type="button" onclick="window.location.href='{{ route('portal.browse-events') }}'"
class="bg-deepOcean text-white text-sm font-bold px-6 py-3 rounded-xl hover:bg-softMutedTeal transition shadow-sm">
    Browse Events
</button>
                </div>
            </div>

            <div class="lg:col-span-7 w-full h-full relative flex items-center justify-center">
                <div class="absolute inset-0 bg-gradient-to-tr from-iceBlue/40 to-orange-50/30 rounded-3xl -rotate-2 scale-102 blur-sm"></div>
                <img src="{{ asset('images/hero-section.png') }}" 
                     alt="Technical Seminar Presentation Masterclass Artwork" 
                     class="relative z-10 w-full h-auto object-cover rounded-2xl shadow-xl border border-gray-100 transition-transform duration-500 hover:scale-[1.01]">
            </div>

        </div>
    </header>

    <footer class="bg-white border-t border-gray-100 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-sm text-slateGray">
            &copy; 2026 Training Management System (TSM ADMIN). All rights reserved.
        </div>
    </footer>

   <script>
    function toggleSection(sectionId) {
        const sections = ['features', 'about']; // Add any future sections here
        
        sections.forEach(id => {
            const el = document.getElementById(id);
            if (id === sectionId) {
                // Logic to toggle the specific section
                if (el.classList.contains('hidden')) {
                    el.classList.remove('hidden');
                    setTimeout(() => { el.classList.remove('opacity-0'); el.classList.add('opacity-100'); }, 20);
                    el.scrollIntoView({ behavior: 'smooth' });
                } else {
                    el.classList.remove('opacity-100');
                    el.classList.add('opacity-0');
                    setTimeout(() => el.classList.add('hidden'), 500);
                }
            } else {
                // Close all others
                el.classList.remove('opacity-100');
                el.classList.add('opacity-0');
                setTimeout(() => el.classList.add('hidden'), 500);
            }
        });
    }
</script>
</body>
</html>