<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Materials | TSM</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkSlate: '#082020',
                        softOrange: '#E57A44',
                        terracotta: '#D1432A',
                        deepOcean: '#0C4A60',
                        slateGray: '#5B7582',
                        softMutedTeal: '#4F9DA6',
                        iceBlue: '#DDF2F7',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen font-sans text-gray-900">

    <div class="max-w-5xl mx-auto p-4 sm:p-8">
        
        <div class="mb-6">
            <a href="{{ route('portal.host') }}" class="text-xs font-bold text-deepOcean hover:text-softMutedTeal transition">&larr; Back to Dashboard</a>
        </div>

        <h1 class="text-3xl font-black text-darkSlate tracking-tight mb-8">Manage Seminar Materials</h1>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 text-sm rounded-xl font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl font-medium">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
            <h2 class="text-sm font-bold text-darkSlate uppercase tracking-wider mb-4">Upload New Resource</h2>
            
<form action="{{ route('portal.materials.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label class="block text-xs font-bold text-slateGray uppercase tracking-wider mb-2">Material Reference Name</label>
        <input type="text" name="title" required placeholder="e.g., Advanced JavaScript Presentation Deck" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-softMutedTeal text-sm">
    </div>

    <div class="mt-4">
        <label class="block text-xs font-bold text-slateGray uppercase tracking-wider mb-2">Select File (PDF, SLIDE, ARCHIVE)</label>
        <input type="file" name="material_file" required class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-iceBlue file:text-deepOcean hover:file:bg-opacity-80">
    </div>

    <div class="mt-4">
        <label class="block text-xs font-bold text-slateGray uppercase tracking-wider mb-2">Assign to Event</label>
        <select name="event_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:border-softMutedTeal text-sm">
            @foreach($events as $event)
                <option value="{{ $event->event_id }}">{{ $event->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="mt-6 text-right">
        <button type="submit" class="bg-softOrange text-white font-bold text-sm px-6 py-2.5 rounded-xl hover:bg-terracotta transition shadow-sm">
            Upload Document
        </button>
    </div>
</form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-100">
                <h3 class="text-xs font-bold text-slateGray uppercase tracking-wider">Active Uploaded Resources</h3>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50/50 text-slateGray font-bold uppercase text-[10px] tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3.5">Title</th>
                        <th class="px-6 py-3.5">Storage Path Link</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
    @forelse($materials as $material)
        <tr class="hover:bg-gray-50/50 transition">
            <td class="px-6 py-4 text-sm font-semibold text-darkSlate">
                {{ $material->title }}
                <span class="block text-[10px] font-medium text-slateGray mt-0.5">Linked Event: {{ $material->event->title }}</span>
            </td>
            <td class="px-6 py-4 text-xs font-mono text-slateGray">
                <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="text-deepOcean hover:underline flex items-center gap-1">
                    {{ $material->file_path }}
                </a>
            </td>
            <td class="px-6 py-4 text-right text-xs">
                <span class="text-slateGray">Active</span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="3" class="p-8 text-center text-xs text-slateGray">
                No materials uploaded yet.
            </td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-xl border border-gray-100">
            <h3 class="text-lg font-black text-darkSlate mb-2">Modify Document Settings</h3>
            <p class="text-xs text-slateGray mb-4">Change the title parameter or upload a fresh file to overwrite the asset.</p>
            
            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs font-bold text-slateGray uppercase mb-1">Document Reference Name</label>
                    <input type="text" id="edit_title" name="material_title" required
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 bg-gray-50/50 focus:outline-none focus:border-softMutedTeal">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slateGray uppercase mb-1">Swap Asset File (Optional)</label>
                    <p class="text-[11px] text-slateGray mb-2">Current Type: <span id="edit_type" class="font-bold uppercase text-softOrange"></span></p>
                    <input type="file" name="seminar_file"
                           class="w-full text-sm text-slateGray border border-gray-200 rounded-lg p-1.5 bg-gray-50/50 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-iceBlue file:text-deepOcean">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-xs border border-gray-200 rounded-lg font-bold text-slateGray hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs bg-softOrange text-white rounded-lg font-bold hover:bg-terracotta shadow-sm">Save Modifications</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, title, type) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');
            const titleInput = document.getElementById('edit_title');
            const typeLabel = document.getElementById('edit_type');

            // Set form destination dynamically based on the file ID
            form.action = `/portal/host/materials/${id}`;
            
            // Inject existing values into form elements
            titleInput.value = title;
            typeLabel.textContent = type;

            // Unhide layout structure
            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classWith('hidden');
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</body>
</html>