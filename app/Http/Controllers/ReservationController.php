<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Order;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input (Tambahkan waktu_jam dan tanggal_janji)
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'jenis_layanan' => 'required|string',
            'tanggal_acara' => 'nullable|date', 
            'tanggal_janji' => 'nullable|date', // Berjaga-jaga jika cache browser masih mengirim nama lama
            'waktu_jam' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        // 2. Normalisasi Nomor WhatsApp
        $phone = $request->input('whatsapp');
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // 3. Simpan atau Update Data Pelanggan di CRM
        $customer = Customer::firstOrCreate(
            ['whatsapp' => $phone],
            [
                'nama_lengkap' => $request->input('nama_lengkap'),
                'status_lead' => 'Baru' 
            ]
        );

        // 4. Amankan Data Tanggal & Jam
        // Mengambil tanggal (Bisa dari input 'tanggal_acara' atau 'tanggal_janji')
        $tanggal = $request->input('tanggal_acara') ?? $request->input('tanggal_janji');
        $waktu = $request->input('waktu_jam');
        $catatanAsli = $request->input('catatan');
        
        // Kita gabungkan info Jam ke dalam Catatan agar tidak hilang di Database
        $catatanFinal = $catatanAsli;
        if ($waktu) {
            $catatanFinal = "Waktu Reservasi: " . $waktu . "\n" . $catatanAsli;
        }

        // 5. Simpan Data Reservasi ke Tabel Orders
        $order = Order::create([
            'customer_id' => $customer->id,
            'jenis_layanan' => $request->input('jenis_layanan'), 
            'tanggal_acara' => $tanggal, 
            'catatan' => $catatanFinal, 
            'status_pesanan' => 'Menunggu', 
        ]);

        // 6. Susun Template Pesan WhatsApp untuk Admin
        $text = "*RESERVASI BARU - RENY ANDRY*\n\n";
        $text .= "• *Nama:* " . $customer->nama_lengkap . "\n";
        $text .= "• *WhatsApp:* " . $customer->whatsapp . "\n";
        $text .= "• *Layanan:* " . $order->jenis_layanan . "\n";
        $text .= "• *Tanggal:* " . ($tanggal ? date('d-m-Y', strtotime($tanggal)) : '-') . "\n";
        
        if ($waktu) {
            $text .= "• *Jam:* " . $waktu . "\n";
        }
        if ($catatanAsli) {
            $text .= "• *Catatan:* " . $catatanAsli . "\n";
        }
        
        $text .= "\nMohon segera diproses oleh tim Admin / CS. Terima kasih.";

        // Nomor tujuan WhatsApp Butik
        $admin_whatsapp = "6281388129886"; 

        $wa_url = "https://wa.me/" . $admin_whatsapp . "?text=" . urlencode($text);

        // 7. Redirect langsung ke WhatsApp
        return redirect()->away($wa_url);
    }
}