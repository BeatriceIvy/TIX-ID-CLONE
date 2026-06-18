@extends('layouts.app')

@section('title', 'Pilih Kursi - ' . $schedule->movie->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/booking.css') }}">
@endpush

@section('content')
        <div class="container">
            <div class="booking-container">

                <h2 style="color: var(--text-color);">PILIH KURSI</h2>
                <p style="color: #ff5722; font-weight: bold;">{{ $schedule->movie->title }}</p>
                <p style="color: gray; font-size: 14px;">{{ $schedule->cinema->name }} | 🕒
                    {{ \Carbon\Carbon::parse($schedule->show_time)->format('H:i') }}</p>

                <div class="screen">LAYAR BIOSKOP UIN TIX</div>

                <div class="seating-layout">
                    @php 
                        $rows = ['A', 'B', 'C', 'D', 'E'];
                    @endphp
                    @foreach($rows as $row)
                        @for($i = 1; $i <= 10; $i++)
                            <button class="seat" onclick="toggleSeat(this, '{{ $row . $i }}')">
                                    {{ $row . $i }}
                                    </button>
                        @endfor
                    @endforeach
                </div>

                <div class="checkout-panel">

                                           <h3 style="color: var(--text-color); margin-bottom: 10px;">Ringkasan Pemesana
    n                       </h3>
    <p style="color: var(--text-color);">Kursi Dipilih: <span id="selected-seats-text" style="font-weight: bold; color: #ff5722;">Belum ada</span></p>
                    <p style="color: var(--text-color);">Total Harga: <span id="total-price-text" style="font-weight: bold; color: #2e7d32;">Rp 0</span></p>

                                    <form action="{{ route('ticket.checkout', $schedule->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                        <input type="hidden" name="seats" id="seats-input">
        <button type="submit" class="btn-pay">Konfirmasi Pemesanan & Bayar</button>
    </form>
                </div>

            </div>
        </div>
    <script>
        let selectedSeats = [];
        const pricePerSeat = {{ $schedule->price }};

        function toggleSeat(button, seatNumber) {
            if (button.classList.contains('selected')) {
                button.classList.remove('selected');
                selectedSeats = selectedSeats.filter(seat => seat !== seatNumber);
            } else {
                button.classList.add('selected');
                selectedSeats.push(seatNumber);
            }

    // Update Teks Ringkasan
            document.getElementById('selected-seats-text').innerText = selectedSeats.length > 0 ? selectedSeats.join(', ') : 'Belum ada';

            // Hitung Total Bayar
    const total = selectedSeats.length * pricePerSeat;
            document.getElementById('total-price-text').innerText = 'Rp ' + total.toLocaleString('id-ID');

            // Masukkan data ke input form hidden
            document.getElementById('seats-input').value = selectedSeats.join(',');
        }
    </script>
@endsection