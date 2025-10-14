<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Loan;
use Barryvdh\DomPDF\Facade\Pdf;

class MemberController extends Controller
{
    public function index()
    {
        $members = User::where('role', 'anggota')->get();
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip_nis' => 'required|unique:users,nip_nis',
            'name' => 'required',
        ]);

        $member = User::create([
            'nip_nis' => $request->nip_nis,
            'name' => $request->name,
            'role' => 'anggota',
            'password' => Hash::make('password123'), // password default
        ]);

        // Generate QR Code file
        $qrCodeName = $member->nip_nis . '.svg';

        // Simpan QR code sebagai file SVG di public/qrcodes
        QrCode::format('svg')
        ->size(200)
        ->generate($member->id, public_path('qrcodes/' . $qrCodeName));

        // Update nama file QR code di database
        $member->update(['qr_code' => $qrCodeName]);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan dan telah dibuatkan QR Codenya.');
    }

    public function edit(User $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        // Validasi input
        $request->validate([
            'nip_nis' => 'required|unique:users,nip_nis,' . $member->id,
            'name' => 'required',
        ]);

        $oldNip = $member->nip_nis; // NIP lama
        $newNip = $request->nip_nis;

        // Update data anggota
        $member->update([
            'nip_nis' => $newNip,
            'name' => $request->name,
        ]);

        // Jika NIP berubah, regenerate QR Code
        if ($oldNip !== $newNip) {

            // Hapus QR Code lama jika ada
            if ($member->qr_code && file_exists(public_path('qrcodes/' . $member->qr_code))) {
                unlink(public_path('qrcodes/' . $member->qr_code));
            }

            // Generate QR Code baru pakai SVG
            $qrCodeName = $newNip . '.svg';
            QrCode::format('svg')->size(200)
                ->generate($newNip, public_path('qrcodes/' . $qrCodeName));

            // Update nama file QR di database
            $member->update(['qr_code' => $qrCodeName]);
    }

        return redirect()->route('members.index')->with('success', 'Anggota berhasil diperbarui dan QR Code diregenerate.');

    }

    public function destroy(User $member)
    {
        // Hapus QR Code
        if ($member->qr_code && file_exists(public_path('qrcodes/' . $member->qr_code))) {
            unlink(public_path('qrcodes/' . $member->qr_code));
        }

        $member->delete();
        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus.');
    }

    public function downloadQr(User $member)
    {
        $file = public_path('qrcodes/' . $member->qr_code);

        if (file_exists($file)) {
            return response()->download($file, $member->name . '.svg'); // nama file saat di-download
        } else {
            return redirect()->back()->with('error', 'QR Code tidak ditemukan.');
        }
    }

    public function info($id)
    {
        $user = User::where('id', $id)->where('role', 'anggota')->firstOrFail();

        $peminjaman = Loan::with('book')
            ->where('member_id', $id)
            ->where('status', 'dipinjam')
            ->get();

        foreach ($peminjaman as $pinjam) {
            $pinjam->sisa_hari = now()->diffInDays($pinjam->tanggal_jatuh_tempo, false);
        }

        return view('admin.members.info', compact('user', 'peminjaman'));
    }

    public function showByNipNis($nip_nis)
    {
        $anggota = User::where('nip_nis', $nip_nis)->first();

        $peminjaman = Loan::with('book')
            ->where('member_id', $id)
            ->where('status', 'dipinjam')
            ->get();

        foreach ($peminjaman as $pinjam) {
            $pinjam->sisa_hari = now()->diffInDays($pinjam->tanggal_jatuh_tempo, false);
        }

        if (!$anggota) {
            abort(404, 'Anggota tidak ditemukan');
        }

        return view('admin.members.info', compact('user', 'peminjaman'));
    }

    public function downloadCard(User $member)
    {
        $pdf = Pdf::loadView('admin.members.kartu', compact('member'))
        ->setPaper('a7', 'landscape')
        ->setOption('defaultFont', 'Arial');

        return $pdf->download($member->name . '_kartu.pdf');
    }

}
