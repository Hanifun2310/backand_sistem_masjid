<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\Coupon;
use App\Models\Mudhohi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QurbanController extends Controller
{
    /**
     * Fungsi Helper untuk Kirim WhatsApp via Fonnte
     */
    private function sendWhatsApp(string $target, string $message): bool
    {
        $token = env('FONNTE_TOKEN');
        
        if (!$token) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', // Otomatis handle nomor lokal Indonesia
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 1. Ambil Semua Data Hewan & Mudhohi (Buat Dashboard Flutter)
     */
    public function getAnimals(): JsonResponse
    {
        $animals = Animal::with('mudhohis')->get();
        
        return response()->json([
            'success' => true,
            'message' => 'List data hewan qurban berhasil diambil',
            'data' => $animals
        ], 200);
    }

    /**
     * 2. Input Hewan Baru + Mudhohi (Pendaftaran)
     */
    public function storeAnimalWithMudhohi(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|unique:animals,code',
            'type' => 'required|in:sapi,kambing',
            'weight' => 'nullable|string',
            'mudhohis' => 'required|array|min:1',
            'mudhohis.*.name' => 'required|string',
            'mudhohis.*.phone_number' => 'required|string',
        ]);

        // 1. Simpan Data Hewan
        $animal = Animal::create([
            'code' => $request->code,
            'type' => $request->type,
            'weight' => $request->weight,
            'status' => 'belum_datang'
        ]);

        // 2. Simpan Semua Mudhohi yang Terikat ke Hewan Tersebut
        foreach ($request->mudhohis as $m) {
            $mudhohi = Mudhohi::create([
                'animal_id' => $animal->id,
                'name' => $m['name'],
                'phone_number' => $m['phone_number'],
                'address' => $m['address'] ?? null,
            ]);

            // Kirim WA Notifikasi Pendaftaran Berhasil
            $pesanWA = "Halo Kak {$mudhohi->name},\n\nTerima kasih, hewan qurban Anda ({$animal->type}) dengan kode urut *{$animal->code}* telah berhasil didaftarkan di sistem panitia.\n\nStatus saat ini: *Belum Datang*.\nKami akan terus mengabari Anda via WhatsApp selama proses berlangsung.";
            $this->sendWhatsApp($mudhohi->phone_number, $pesanWA);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data hewan dan mudhohi berhasil disimpan, notifikasi WA terkirim',
            'data' => $animal->load('mudhohis')
        ], 201);
    }

    /**
     * 3. Update Status Hewan Pas Hari-H (Trigger WA Otomatis)
     */
    public function updateAnimalStatus(Request $request, $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:belum_datang,di_kandang,siap_potong,sudah_dipotong,selesai_dikemas'
        ]);

        $animal = Animal::with('mudhohis')->findOrFail($id);
        $animal->update(['status' => $request->status]);

        // Mapping pesan WA berdasarkan status baru
        $statusLabels = [
            'di_kandang' => 'Sudah berada di kandang panitia',
            'siap_potong' => 'Sedang dalam antrean siap sembelih',
            'sudah_dipotong' => 'Telah SELESAI DISEMBELIH (Alhamdulillah)',
            'selesai_dikemas' => 'Telah selesai dikemas dan siap didistribusikan'
        ];

        // Kirim WA ke semua Mudhohi yang punya hewan ini
        if (array_key_exists($request->status, $statusLabels)) {
            foreach ($animal->mudhohis as $mudhohi) {
                $pesanWA = "Halo Kak {$mudhohi->name},\n\nMenginfokan update terbaru untuk hewan qurban Anda (*{$animal->code}*).\n\nStatus Terbaru: *{$statusLabels[$request->status]}*.\n\nSemoga ibadah qurban kita semua diterima dan penuh berkah. Amin.";
                $this->sendWhatsApp($mudhohi->phone_number, $pesanWA);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Status hewan berhasil diperbarui dan notifikasi WA dikirim',
            'data' => $animal
        ], 200);
    }

    /**
     * 4. Scan QR Code Kupon Penerima Daging (Hari-H Fitur Flutter)
     */
    public function scanCoupon(Request $request): JsonResponse
    {
        $request->validate([
            'coupon_code' => 'required|string'
        ]);

        $coupon = Coupon::query()->where('coupon_code', $request->coupon_code)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon tidak valid / Tidak ditemukan!'
            ], 404);
        }

        if ($coupon->status === 'sudah_diambil') {
            return response()->json([
                'success' => false,
                'message' => "PERINGATAN! Kupon ini SUDAH DIAMBIL pada: {$coupon->scanned_at->format('H:i:s d-m-Y')}"
            ], 400);
        }

        // Update status kupon jadi sudah diambil
        $coupon->update([
            'status' => 'sudah_diambil',
            'scanned_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil! Kupon VALID. Silakan serahkan daging qurban.',
            'data' => $coupon
        ], 200);
    }
}