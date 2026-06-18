@extends('layouts.app')

@section('title', $movie->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/detail.css') }}">
@endpush

@section('content')
    {{-- GANTI BARIS INI --}}
    <div class="hero-detail" style="--bg-poster: url('{{ asset('assets/image/' . $movie->poster) }}');">
        <div class="detail-poster">
            <img src="{{ asset('assets/image/' . $movie->poster) }}" alt="{{ $movie->title }}">
        </div>
        <div class="detail-info">
            <h1>{{ $movie->title }}</h1>
            <div class="rating">
                <i class="fa-solid fa-star"></i>
                <p>{{ $movie->rating }}/10</p>
                <h4 class="vote">(100 vote)</h4>
            </div>
            <p class="direct">Director : {{ $movie->director }}</p>
            <p class="direct">Sinopsis : {{ $movie->synopsis }}</p>
            <button class="btn-primary"><i class="fa-solid fa-play"></i>Tonton Trailer</button>
            <button class="btn-secondary"><i class="fa-regular fa-heart"></i>Favorit</button>
            <hr style="margin-top:20px; background-color: rgba(0, 0, 0, 0.05);">
            <div class="icon">
                <i class="fa-regular fa-clock"></i>
                <div class="text">
                    <p class="normal">{{ $movie->duration }}</p>
                    <p class="litle">Durasi</p>
                </div>
                <p>|</p>
                <i class="fa-regular fa-calendar"></i>
                <div class="text">
                    <p class="normal">2026</p>
                    <p class="litle">Tayang</p>
                </div>
                <p>|</p>
                <i class="fa-solid fa-person"></i>
                <div class="text">
                    <p class="normal">{{ $movie->age }}</p>
                    <p class="litle">Usia</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <h3>PILIH TANGGAL (Solusi Booking H+)</h3>
        <div class="date-selector">
            @foreach($dates as $d)
                <a href="{{ route('movies.show', ['id' => $movie->id, 'date' => $d['date']]) }}"
                    class="date-btn {{ $selectedDate == $d['date'] ? 'active' : '' }}">
                    {{ $d['label'] }}<br>
                    <small>{{ \Carbon\Carbon::parse($d['date'])->format('d M') }}</small>
                </a>
            @endforeach
        </div>

        <h3>JADWAL BIOSKOP & LOKASI</h3>
        @if($schedules->isEmpty())
            <p style="color: gray; font-style: italic; margin-top: 15px;">Tidak ada jadwal penayangan untuk tanggal
                yang dipilih.</p>
        @else
            @foreach($schedules as $cinemaId => $cinemaSchedules)
                @php $cinema = $cinemaSchedules->first()->cinema; @endphp
                <div class="cinema-schedule-card">
                    <div class="cinema-header">
                        <div class="cinema-info">
                            <h4 style="margin: 0 0 5px 0;">{{ $cinema->name }}</h4>
                            <small style="color: gray;">📍 {{ $cinema->address }}</small>
                        </div>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $cinema->latitude }},{{ $cinema->longitude }}"
                            target="_blank" class="maps-link">
                            🗺️ Lihat Peta
                        </a>
                    </div>
                    <div class="time-slots">
                        @foreach($cinemaSchedules as $schedule)
                            {{-- Mengubah button menjadi tag <a> yang mengarah ke route booking --}}
                                <a href="{{ route('ticket.booking', $schedule->id) }}" class="time-btn" style="text-decoration: none;">
                                    {{ \Carbon\Carbon::parse($schedule->show_time)->format('H:i') }}
                                    <br>
                                    <small style="font-size: 10px; opacity: 0.8;">
                                        Rp {{ number_format($schedule->price, 0, ',', '.') }}
                                    </small>
                                </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif

    </div>

@endsection