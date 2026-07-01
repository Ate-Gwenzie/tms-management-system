<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | {{ $seminar->title ?? 'Program Details' }}</title>
    <link class="icon" type="image/png" href="{{ url('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: 700; color: #1e3a5f; }
        .btn-more { border: none; background: transparent; padding: 0.5rem; color: #6c757d; }
        .btn-more:hover { color: #212529; }
        
        @media (min-width: 992px) {
            .sticky-lg-top-custom {
                position: sticky;
                top: 20px;
                z-index: 1020;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('client.seminars.index') }}">⚡ TMS SYSTEM</a>
            
            <div class="ms-auto d-flex gap-2">
                @if(Auth::check() && Auth::id() === ($seminar->instructor_id ?? null))
                    <a href="{{ route('client.seminars.manage', $seminar->event_id) }}" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="fas fa-tasks"></i>
                        <span>Manage Event</span>
                    </a>
                @endif

                <a href="{{ route('client.seminars.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    <span class="d-none d-md-inline">Back to Available Programs</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-4 my-md-5">
    
    @if(session('success'))
        <div id="flash-notification" class="alert alert-success border-0 shadow-lg position-fixed top-0 start-50 translate-middle-x mt-4 p-0 overflow-hidden" style="z-index: 1080; min-width: 320px; border-radius: 8px; background-color: #ffffff;" role="alert">
            <div class="d-flex align-items-center p-3 gap-3">
                <div class="bg-success text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; min-width: 32px;">
                    <i class="fas fa-check"></i>
                </div>
                <div class="flex-grow-1">
                    <p class="mb-0 fw-semibold text-dark" style="font-size: 0.95rem;">Success</p>
                    <p class="mb-0 text-muted small">{{ session('success') }}</p>
                </div>
            </div>

            <div class="position-absolute bottom-0 start-0 w-100 bg-light" style="height: 4px;">
                <div id="notification-progress" class="bg-success h-100" style="width: 100%; transition: width 5s linear;"></div>
            </div>
        </div>
    @endif

        <div class="row g-4">
            
            <div class="col-lg-8 order-2 order-lg-1">
                <div class="card border-0 shadow-sm p-4 mb-4 bg-white">
                    
                    @if(!empty($seminar->image_path))
                        <img src="{{ url($seminar->image_path) }}" class="img-fluid rounded mb-3" alt="{{ $seminar->title ?? 'Event Banner' }}" style="max-height: 350px; object-fit: cover; width: 100%;">
                    @else
                        <div class="bg-light rounded text-center mb-3 p-4 d-flex align-items-center justify-content-center" style="height: 260px;">
                            <img src="{{ url('images/logo.png') }}" class="img-fluid" alt="Default Global Logo" style="max-height: 100%; object-fit: contain;">
                        </div>
                    @endif

                    <span class="badge bg-info text-dark align-self-start mb-2">{{ $seminar->category ?? 'Technical Program' }}</span>
                    <h1 class="fw-bold mb-3 h2 h1-md">{{ $seminar->title ?? 'Advanced Program Course' }}</h1>
                    <p class="text-muted fs-5 mb-0">
                        {{ $seminar->description ?? 'No description available.' }}
                    </p>
                </div>

                <h3 class="fw-bold my-4 text-secondary h4">Scheduled Program Sessions</h3>
                
                @if(isset($seminar->sessions) && $seminar->sessions->count() > 0)
                    <div class="row row-cols-1 g-3">
                        @foreach($seminar->sessions as $session)
                            <div class="card border-0 shadow-sm mb-2">
                                <div class="card-body d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
                                    
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-1 text-primary">{{ $session->session_title }}</h5>
                                        <p class="mb-0 text-muted small">
                                            📅 <strong>Timeline:</strong> {{ \Carbon\Carbon::parse($session->start_date)->format('M d, Y g:i A') }} - {{ \Carbon\Carbon::parse($session->end_date)->format('g:i A') }}
                                        </p>
                                    </div>
                                    
                                    <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-md-5 gap-3 w-100 w-sm-auto">
                                        <span class="badge bg-secondary p-2 text-nowrap">
                                            <i class="fas fa-map-marker-alt me-1"></i> {{ $session->location ?? $seminar->location ?? 'Main Hall' }}
                                        </span>
                                        
                                        <div class="dropdown">
                                            <button class="btn-more" type="button" id="sessionMenu{{ $session->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="sessionMenu{{ $session->id }}">
                                                <li>
                                                    <a class="dropdown-item text-danger small" href="#" onclick="event.preventDefault(); alert('Session reported.');">
                                                        <i class="fas fa-flag me-2"></i> Report Session
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-warning border-0 shadow-sm">
                        No active technical sessions scheduled inside this track timeline just yet.
                    </div>
                @endif
            </div>

            <div class="col-lg-4 order-1 order-lg-2">
                <div class="card border-0 shadow-sm text-center p-4 bg-white sticky-lg-top-custom">
                    <h4 class="fw-bold mb-3 h5">Seat Management</h4>
                    <p class="text-muted small mb-4">Secure your profile credentials registration seat inside this interactive technical track lineup.</p>

                    @if(isset($isEnrolled) && $isEnrolled)
                        <div class="border rounded p-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> Seat Confirmed</span>
                                
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border-0" type="button" id="registrationMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h text-muted"></i> More
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="registrationMenu">
                                        <li>
                                            <form action="{{ route('client.seminars.unregister', $seminar->event_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove your registration?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger small">
                                                    <i class="fas fa-user-minus me-2"></i> Remove Registration
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <button class="btn btn-outline-primary w-100 mb-2 fw-bold" data-bs-toggle="modal" data-bs-target="#ticketModal">
                                <i class="fas fa-ticket-alt me-2"></i>View Digital Ticket
                            </button>

                            @if(($seminar->status ?? '') === 'completed' && !empty($seminar->certificate_pdf))
                                <a href="{{ url($seminar->certificate_pdf) }}" target="_blank" class="btn btn-primary w-100 py-2 fw-bold mb-3 shadow-sm">
                                    <i class="fas fa-award me-2"></i>Download Certificate (PDF)
                                </a>
                            @elseif(($seminar->status ?? '') === 'completed')
                                <button class="btn btn-light border w-100 py-2 mb-3 text-muted small disabled" disabled>
                                    <i class="fas fa-hourglass-half me-2"></i>Certificate under preparation
                                </button>
                            @else
                                <button class="btn btn-light border w-100 py-2 mb-3 text-muted small disabled" disabled>
                                    <i class="fas fa-lock me-2"></i>Available on completion
                                </button>
                            @endif

                            <button class="btn btn-success w-100 py-3 fw-bold disabled" disabled>
                                ✓ You Are Registered
                            </button>
                        </div>
                    @else
                        <form action="{{ route('client.seminars.register', $seminar->event_id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100 py-3 fw-bold text-white fs-5 shadow-sm">
                                <i class="fas fa-ticket-alt me-2"></i>Register
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @if(isset($isEnrolled) && $isEnrolled)
    <div class="modal fade" id="ticketModal" tabindex="-1" aria-labelledby="ticketModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom-0">
                    <h5 class="modal-title fw-bold text-primary" id="ticketModalLabel">Your Entry Pass</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <p class="text-muted small mb-3 fw-medium">{{ $seminar->title ?? 'Seminar Details' }}</p>
                    <div class="bg-light p-3 rounded border d-inline-block mb-3">
                        <div id="qrcode"></div>
                    </div>
                    
                    @if(!empty($ticketId))
                        <p class="text-dark fw-bold small mb-1">{{ $ticketId }}</p>
                    @endif
                    <p class="text-secondary small mb-0"><i class="fas fa-qrcode me-1"></i> Scan at counter desk</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var notification = document.getElementById('flash-notification');
            var progressBar = document.getElementById('notification-progress');
            
            if (notification && progressBar) {
                setTimeout(function() {
                    progressBar.style.width = '0%';
                }, 50);

                setTimeout(function() {
                    var alertInstance = new bootstrap.Alert(notification);
                    if (alertInstance) {
                        alertInstance.close();
                    }
                }, 5000);
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var qrContainer = document.getElementById("qrcode");
            if (qrContainer) {
                var qrPayload = "{{ $ticketId ?? 'ENROLL-USER-' . (Auth::id() ?? 'GUEST') . '-SEM-' . ($seminar->event_id ?? 1) }}";
                new QRCode(qrContainer, {
                    text: qrPayload,
                    width: 160,
                    height: 160,
                    colorDark : "#1e3a5f",
                    colorLight : "#ffffff",
                    correctLevel : QRCode.CorrectLevel.H
                });
            }
        });
    </script>
</body>
</html>