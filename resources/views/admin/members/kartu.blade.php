<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border: 2px solid #000; font-family: Arial; font-size: 10px;">
        <tr>
            <td colspan="2" style="text-align: center; padding: 8px; border-bottom: 1px solid #000;">
                <b>KARTU ANGGOTA PERPUSTAKAAN</b>
            </td>
        </tr>
        <tr>
            <td width="70%" style="padding: 5px; vertical-align: top;">
                <b>Nama:</b> {{ $member->name }}<br>
                <b>NIP/NIS:</b> {{ $member->nip_nis }}<br>
                <b>Role:</b> {{ $member->role }}<br>
                <b>Bergabung:</b> {{ $member->created_at->format('d/m/Y') }}
            </td>
            <td width="30%" style="text-align: center; padding: 5px; vertical-align: middle;">
                @if(file_exists(public_path('qrcodes/' . $member->qr_code)))
                    <img src="{{ public_path('qrcodes/' . $member->qr_code) }}" 
                         style="width: 60px; height: 60px; border: 1px solid #000;">
                @else
                    <div style="width: 60px; height: 60px; border: 1px solid #000; display: table-cell; vertical-align: middle; text-align: center; font-size: 8px;">
                        QR CODE
                    </div>
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center; padding: 5px; border-top: 1px solid #000;">
                <b>SIPUS - Sistem Informasi Perpustakaan</b>
            </td>
        </tr>
    </table>
</body>
</html>