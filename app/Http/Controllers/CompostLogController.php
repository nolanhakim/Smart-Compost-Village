<?php

namespace App\Http\Controllers;

use App\Models\CompostLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\CompostNotificationMail;

class CompostLogController extends Controller
{
    /**
     * Store a newly created compost log in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_input' => 'required|date',
            'berat_sampah' => 'required|numeric|min:0.1',
            'jenis_sampah' => 'required|string|in:Sisa Dapur,Limbah Kebun,Campuran',
        ], [
            'tanggal_input.required' => 'Tanggal input wajib diisi.',
            'tanggal_input.date' => 'Format tanggal tidak valid.',
            'berat_sampah.required' => 'Berat sampah wajib diisi.',
            'berat_sampah.numeric' => 'Berat sampah harus berupa angka.',
            'berat_sampah.min' => 'Berat sampah minimal 0.1 Kg.',
            'jenis_sampah.required' => 'Jenis sampah wajib dipilih.',
            'jenis_sampah.in' => 'Kategori jenis sampah tidak valid.',
        ]);

        $user = auth()->user();
        $inputDate = Carbon::parse($request->tanggal_input);
        $harvestDate = $inputDate->copy()->addDays(30);

        $log = CompostLog::create([
            'user_id' => $user->id,
            'nama_penyumbang' => $user->nama_lengkap,
            'wilayah_rw' => $user->wilayah_rw ?? '-',
            'berat_sampah' => $request->berat_sampah,
            'jenis_sampah' => $request->jenis_sampah,
            'tanggal_input' => $request->tanggal_input,
            'tanggal_panen_estimasi' => $harvestDate->format('Y-m-d'),
            'sync_status' => 'pending',
        ]);

        \App\Models\ActivityLog::log(
            'Mengajukan Setoran Sampah Baru',
            'Transaksi',
            'Setoran ' . $request->berat_sampah . ' Kg sampah organik kategori ' . $request->jenis_sampah . '.',
            'info'
        );

        if ($user && $user->email) {
            try {
                Mail::to($user->email)->send(new CompostNotificationMail($log, 'submitted'));
            } catch (\Exception $e) {
                // Log warning but allow the request to proceed successfully
                logger('Gagal mengirim email setoran: ' . $e->getMessage());
            }
        }

        return redirect('/?tab=logbook')->with('success', 'Data Setoran Sampah Organik Berhasil Disimpan!');
    }

    /**
     * Remove the specified compost log from storage.
     */
    public function destroy(CompostLog $log)
    {
        // Log the activity before deleting
        \App\Models\ActivityLog::log(
            'Menghapus Setoran Sampah',
            'Transaksi',
            'Menghapus setoran ' . $log->berat_sampah . ' Kg sampah organik kategori ' . $log->jenis_sampah . ' milik ' . $log->nama_penyumbang . '.',
            'warning'
        );

        $log->delete();

        return redirect('/admin?tab=logbook')->with('success', 'Data Setoran Sampah Organik Berhasil Dihapus!');
    }
}
