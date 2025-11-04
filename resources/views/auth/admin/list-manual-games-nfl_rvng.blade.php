@extends('layouts.default')
@section('content')
<style>
/* Adjust table spacing and alignment */
.table td, .table th {
    vertical-align: middle;
    padding: 10px 12px;
}

/* Make Home/Away RVNG columns aligned and equal */
.rvng-input {
    width: 150px;
    text-align: center;
    margin-right: 8px;
    border: 1px solid #ccc;
    border-radius: 6px;
    padding: 4px 6px;
    font-size: 0.9rem;
    display: inline-block;
}

/* Make both RVNG columns consistent width */
.table th:nth-child(5),
.table th:nth-child(6),
.table td:nth-child(5),
.table td:nth-child(6) {
    width: 160px;
}

/* Add space between Away RVNG and Action button */
.save-rvng {
    margin-left: 5px;
}

/* Optional: make columns more readable */
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #f8f9fa;
}
</style>


<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0 text-primary">
            <i class="bi bi-calendar2-event"></i> NFL RVNG EDIT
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
