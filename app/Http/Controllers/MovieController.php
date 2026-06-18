<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Cinema;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MovieController extends Controller
{
    public function index()
    {
        // Mengambil semua katalog film untuk Grid View
        $movies = Movie::latest()->get();
        
        // Mengambil data bioskop beserta koordinat peta
        $cinemas = Cinema::all();

        return view('movies.index', compact('movies', 'cinemas'));
    }

    public function show($id, Request $request)
    {
        // 1. Ambil data film berdasarkan ID, jika tidak ada tampilkan 404
    $movie = Movie::findOrFail($id);

    // 2. Buat daftar pilihan tanggal (H, H+1, H+2) untuk tombol filter
    $dates = [
        ['label' => 'Hari Ini', 'date' => Carbon::today()->format('Y-m-d')],
        ['label' => 'Besok', 'date' => Carbon::today()->addDays(1)->format('Y-m-d')],
        ['label' => 'Lusa', 'date' => Carbon::today()->addDays(2)->format('Y-m-d')],
    ];

    // 3. Ambil tanggal yang dipilih dari request, defaultnya adalah hari ini
    $selectedDate = $request->get('date', Carbon::today()->format('Y-m-d'));

    // 4. Ambil jadwal bioskop untuk film ini pada tanggal yang dipilih
    // Kita gunakan 'with' agar data bioskop (cinema) ikut terbawa
    $schedules = \App\Models\Schedule::with('cinema')
        ->where('movie_id', $id)
        ->where('show_date', $selectedDate)
        ->get()
        ->groupBy('cinema_id'); // Dikelompokkan per bioskop

    return view('movies.show', compact('movie', 'dates', 'selectedDate', 'schedules'));
    }

    public function booking($schedule_id)
{
    // Ambil data jadwal beserta relasi film dan bioskopnya
    $schedule = \App\Models\Schedule::with(['movie', 'cinema'])->findOrFail($schedule_id);

    return view('movies.booking', compact('schedule'));
}

public function checkout(Request $request, $schedule_id)
{
    // Tangkap data kursi dan id jadwal dari form
    $seats = $request->input('seats'); // Isinya nanti string seperti "A1,A2"
    
    // Validasi singkat: kalau belum milih kursi, balikkan lagi
    if (empty($seats)) {
        return redirect()->back()->with('error', 'Silakan pilih kursi terlebih dahulu!');
    }

    // Ambil detail jadwal untuk memunculkan ringkasan sukses
    $schedule = \App\Models\Schedule::with(['movie', 'cinema'])->findOrFail($schedule_id);
    
    // Sementara kita return string sukses / tampilan nota buatan dulu ya bro buat tes aliran desainnya
    return "
        <div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>
            <h2 style='color: #2e7d32;'>🎉 PEMESANAN TIKET BERHASIL!</h2>
            <p>Terima kasih telah memesan tiket di TIX UIN.</p>
            <hr style='max-width:400px; opacity:0.3;'>
            <div style='display:inline-block; text-align:left; background:#f5f5f5; padding:20px; border-radius:8px;'>
                <p><strong>Film:</strong> {$schedule->movie->title}</p>
                <p><strong>Bioskop:</strong> {$schedule->cinema->name}</p>
                <p><strong>Nomor Kursi:</strong> <span style='color:#ff5722;'>{$seats}</span></p>
                <p><strong>Jam Tayang:</strong> " . \Carbon\Carbon::parse($schedule->show_time)->format('H:i') . " WIB</p>
            </div>
            <br><br>
            <a href='" . url('/') . "' style='text-decoration:none; color:white; background:#1a2c4c; padding:10px 20px; border-radius:5px;'>Kembali ke Beranda</a>
        </div>
    ";
}
}