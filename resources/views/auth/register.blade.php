<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Registration | TMS</title>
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
<body class="bg-gray-50 font-sans antialiased text-gray-900 min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">

    <div class="sm:mx-auto sm:w-full sm:max-w-md px-4">
        <h2 class="text-center text-3xl font-black text-darkSlate tracking-tight">Create your TMS Account</h2>
        <p class="mt-2 text-center text-sm text-slateGray">
            Already have an account? <a href="/login" class="font-bold text-deepOcean hover:text-softMutedTeal transition">Sign in here</a>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4">
        <div class="bg-white py-8 px-4 shadow-sm rounded-2xl border border-gray-100 sm:px-10">
            
            @if($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-800 text-xs rounded-xl font-medium space-y-1">
                    @foreach($errors->all() as $error)
                        <p>⚠️ {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="/register" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slateGray uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., Jane Doe"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 bg-gray-50/50 focus:outline-none focus:border-softMutedTeal transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slateGray uppercase tracking-wider mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 bg-gray-50/50 focus:outline-none focus:border-softMutedTeal transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slateGray uppercase tracking-wider mb-1">Account Workspace Type</label>
                    <select name="role" id="roleSelector" onchange="toggleTokenField()" required
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 bg-gray-50/50 focus:outline-none focus:border-softMutedTeal text-darkSlate font-medium cursor-pointer transition">
                        <option value="participant" {{ old('role') == 'participant' ? 'selected' : '' }}>Participant (Attendee / Student)</option>
                        <option value="host" {{ old('role') == 'host' ? 'selected' : '' }}>Seminar Host (Instructor / Organizer)</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>System Administrator (Global Oversight)</option>
                    </select>
                </div>

                <div id="tokenField" class="hidden">
                    <label class="block text-xs font-bold text-softOrange uppercase tracking-wider mb-1">Workspace Authorization Token</label>
                    <input type="text" name="role_token" id="tokenInput" placeholder="Enter registration pass key"
                           class="w-full text-sm border border-orange-200 rounded-lg px-3 py-2.5 bg-orange-50/20 focus:outline-none focus:border-softOrange transition font-mono tracking-wide">
                    <p class="text-[10px] text-slateGray mt-1.5 leading-relaxed">High-clearance user roles require a secure token to proceed.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slateGray uppercase tracking-wider mb-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 bg-gray-50/50 focus:outline-none focus:border-softMutedTeal transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slateGray uppercase tracking-wider mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 bg-gray-50/50 focus:outline-none focus:border-softMutedTeal transition">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-softOrange hover:bg-terracotta focus:outline-none transition duration-200 transform active:scale-[0.98]">
                        Complete Account Registration
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
        function toggleTokenField() {
            const role = document.getElementById('roleSelector').value;
            const tokenField = document.getElementById('tokenField');
            const tokenInput = document.getElementById('tokenInput');
            
            if (role === 'host' || role === 'admin') {
                tokenField.classList.remove('hidden');
                tokenInput.setAttribute('required', 'required');
            } else {
                tokenField.classList.add('hidden');
                tokenInput.removeAttribute('required');
                tokenInput.value = ''; // Reset value when switching back
            }
        }

        // Run on window load to preserve field state if redirected back with errors
        window.addEventListener('DOMContentLoaded', toggleTokenField);
    </script>

</body>
</html>