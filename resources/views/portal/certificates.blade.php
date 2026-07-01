<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Workbench | TMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen py-12 px-4 sm:px-6 lg:px-8">

    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
        <div class="mb-8">
            <a href="{{ route('portal.host') }}" class="text-xs font-bold text-deepOcean hover:underline">&larr; Back to Dashboard</a>
            <h1 class="text-2xl font-black text-gray-900 mt-3 tracking-tight">Certificate & Signature Studio</h1>
            <p class="text-xs text-gray-500 mt-1">Upload a layout design background and sign the structural workspace template below.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-xl border border-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('portal.certificates.save') }}" method="POST" enctype="multipart/form-data" onsubmit="prepareFormSubmission(event)">
            @csrf

            <div class="mb-6">
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Target Training Seminar</label>
                <select name="event_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:border-cyan-600 text-sm">
                    @foreach($events as $event)
                        <option value="{{ $event->event_id }}">{{ $event->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Base Certificate Template (PDF Layout)</label>
                <input type="file" name="certificate_pdf" required accept=".pdf" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-cyan-50 file:text-cyan-800 hover:file:bg-opacity-80">
            </div>

            <div class="mb-6">
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">E-Signature Pad (Draw Directly Below)</label>
                <div class="border border-gray-200 rounded-2xl overflow-hidden bg-gray-50 relative">
                    <canvas id="signaturePad" width="600" height="200" class="w-full bg-white block cursor-crosshair"></canvas>
                    <div class="p-2.5 bg-gray-50 border-t border-gray-100 flex justify-between items-center text-xs">
                        <span class="text-gray-400">Sign inside the solid workspace grid boundaries.</span>
                        <button type="button" onclick="clearSignatureCanvas()" class="text-red-600 font-bold hover:underline">Clear Canvas</button>
                    </div>
                </div>
                <input type="hidden" id="signature_data" name="signature_data">
            </div>

            <div class="text-right pt-4 border-t border-gray-100">
                <button type="submit" class="bg-amber-600 text-white font-bold text-sm px-6 py-2.5 rounded-xl hover:bg-amber-700 transition shadow-sm">
                    Lock Design and Configurations
                </button>
            </div>
        </form>
    </div>

    <script>
        const canvas = document.getElementById('signaturePad');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;

        // Initialize drawing properties context styles
        ctx.strokeStyle = '#082020'; // Matching your deep dark slate profile 
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        // Listeners for mouse tracking operations
        canvas.addEventListener('mousedown', (e) => {
            isDrawing = true;
            ctx.beginPath();
            ctx.moveTo(e.offsetX, e.offsetY);
        });

        canvas.addEventListener('mousemove', (e) => {
            if (isDrawing) {
                ctx.lineTo(e.offsetX, e.offsetY);
                ctx.stroke();
            }
        });

        window.addEventListener('mouseup', () => isDrawing = false);

        // Touch support parameters for mobile display screens
        canvas.addEventListener('touchstart', (e) => {
            const rect = canvas.getBoundingClientRect();
            isDrawing = true;
            ctx.beginPath();
            ctx.moveTo(e.touches[0].clientX - rect.left, e.touches[0].clientY - rect.top);
            e.preventDefault();
        });

        canvas.addEventListener('touchmove', (e) => {
            if (isDrawing) {
                const rect = canvas.getBoundingClientRect();
                ctx.lineTo(e.touches[0].clientX - rect.left, e.touches[0].clientY - rect.top);
                ctx.stroke();
            }
            e.preventDefault();
        });

        window.addEventListener('touchend', () => isDrawing = false);

        function clearSignatureCanvas() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }

        function prepareFormSubmission(event) {
            // Convert drawn data contents into alphanumeric payload string format before dispatching form
            const signatureInput = document.getElementById('signature_data');
            
            // Check if canvas is completely empty to prevent dead submissions
            const blankCheck = document.createElement('canvas');
            blankCheck.width = canvas.width;
            blankCheck.height = canvas.height;
            
            if (canvas.toDataURL() === blankCheck.toDataURL()) {
                alert('Please provide a signature before submission.');
                event.preventDefault();
                return false;
            }

            signatureInput.value = canvas.toDataURL();
        }
    </script>
</body>
</html>