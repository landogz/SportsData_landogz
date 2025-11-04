@extends('layouts.default')
@section('content')
<style>
/* Make both RVNG inputs exactly the same width */
.rvng-input {
    width: 100px !important;
    text-align: center;
}

/* Optional: make them visually consistent with Save button height */
.rvng-input, 
.save-rvng {
    height: 32px !important;
    line-height: 32px;
    padding: 0 8px;
}

/* Optional: keep column width balanced */
th:nth-child(5),
th:nth-child(6),
td:nth-child(5),
td:nth-child(6) {
    width: 130px;
}
/* 🟢 Make both inputs uniform and centered */
.rvng-input {
    width: 180px;         /* increased width */
    min-width: 140px;     /* ensures minimum size stays consistent */
    text-align: center;
    display: inline-block;
    transition: all 0.2s ease-in-out;
}

/* 🟢 Make sure the Save button matches input height */
.save-rvng {
    height: 32px;
    padding: 0 12px;
}

/* 🟢 Keep table clean and aligned */
.table td, .table th {
    vertical-align: middle !important;
}

/* 🟡 Adjust widths for medium screens (like tablets) */
@media (max-width: 992px) {
    .rvng-input {
        width: 80px;
        font-size: 0.85rem;
    }
    .save-rvng {
        padding: 0 8px;
        font-size: 0.85rem;
    }
}

/* 🔵 Adjust for small screens (like phones) */
@media (max-width: 576px) {
    table {
        font-size: 0.8rem;
    }

    .rvng-input {
        width: 100%;
        min-width: unset;
        margin-bottom: 4px;
    }

    .save-rvng {
        width: 100%;
        margin-top: 4px;
    }

    /* Stack Home and Away RVNG vertically on narrow screens */
    td:nth-child(5),
    td:nth-child(6) {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
}
</style>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0 text-primary">
            <i class="bi bi-calendar2-event"></i> CBF RVNG EDIT
        </h2>
        <a href="{{ route('nfl.create') }}" class="btn btn-dark shadow-sm px-4">
            <i class="bi bi-plus-circle"></i> Add New Game
        </a>
    </div>

    @if($games->isEmpty())
        <div class="alert alert-info">No games available.</div>
    @else
         <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Event ID</th>
                    <th>Event</th>
                    <th>Game Date</th>
                    <th>Home RVNG</th>
                    <th>Away RVNG</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($games as $index => $game)
                    <tr>
                        <td>{{ ($games->currentPage() - 1) * $games->perPage() + $loop->iteration }}</td>
                        <td>{{ $game->event_id }}</td>
                        <td>{{ $game->event_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($game->event_datetime_input)->format('M d, Y h:i A') }}</td>
                        <td>
                            <input type="text"
                                class="form-control form-control-sm rvng-input w-75"
                                value="{{ $game->home_rvng ?? '' }}"
                                data-event-id="{{ $game->event_id }}"
                                data-side="HOME">
                        </td>
                        <td>
                            <input type="text"
                                class="form-control form-control-sm rvng-input w-75"
                                value="{{ $game->away_rvng ?? '' }}"
                                data-event-id="{{ $game->event_id }}"
                                data-side="AWAY">                           
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success save-rvng"
                                    data-event-id="{{ $game->event_id }}">
                                Save
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-3">
            {{ $games->links() }}
        </div>
    @endif
</div>

{{-- 🟢 Floating success message --}}
<div id="success-message"
     class="alert text-center"
     style="display:none; position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 250px;">
</div>

{{-- 🟡 AJAX script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.save-rvng').forEach(button => {
        button.addEventListener('click', function () {
            const eventId = this.dataset.eventId;
            const inputs = document.querySelectorAll(`.rvng-input[data-event-id="${eventId}"]`);

            inputs.forEach(input => {
                const rvngValue = input.value;
                const side = input.dataset.side;

                fetch('{{ route('update.rvng') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        event_id: eventId,
                        side: side,
                        rvng: rvngValue
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showMessage(`${side} - ${data.message}`, false);
                    } else {
                        showMessage('Error updating RVNG.', true);
                    }
                })
                .catch(() => {
                    showMessage('Something went wrong.', true);
                });
            });
        });
    });

    // ✅ Fading message box
    function showMessage(message, isError = false) {
        const box = document.getElementById('success-message');
        box.textContent = message;
        box.className = 'alert ' + (isError ? 'alert-danger' : 'alert-success');
        box.style.display = 'block';
        box.style.opacity = 1;
        box.style.transition = 'opacity 0.5s ease';

        setTimeout(() => {
            box.style.opacity = 0;
            setTimeout(() => box.style.display = 'none', 500);
        }, 2500);
    }
});
</script>
@endsection
