@extends('layouts.public') <!-- pakai layout landing agar konsisten -->

@section('content')
<div class="container text-center mt-5">
    <h3>Scan QR Code Anggota</h3>
    <div id="reader" style="width:300px; margin:20px auto;"></div>
    <p id="result" class="mt-3 text-success fw-bold"></p>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // tampilkan hasil scan
        document.getElementById("result").innerText = `QR Detected: ${decodedText}`;
        
        // redirect ke halaman info anggota
        window.location.href = "/anggota/" + decodedText + "/info";
    }

    function onScanFailure(error) {
        // ignore jika gagal scan
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", { fps: 10, qrbox: 250 });
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>
@endsection
