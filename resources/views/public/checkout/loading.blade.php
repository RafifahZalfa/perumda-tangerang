<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Memproses Pembayaran...</title>
    <style>
        body {
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .loading-container {
            text-align: center;
        }
        .loading-container img {
            width: 120px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .loading-container p {
            font-size: 1.4rem;
            color: #444;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>

<div class="loading-container">
    <img id="status-img" src="{{ asset('images/loading.gif') }}" alt="Loading">
    <p id="status-text">Mohon tunggu, memproses pembayaran...</p>
</div>

<script>
    // Setelah 1.5 detik, ganti gambar loading menjadi ceklis
    setTimeout(() => {
        document.getElementById('status-img').src = "{{ asset('images/checklist.png') }}";
        document.getElementById('status-text').innerText = "Pembayaran berhasil! Mengarahkan ke struk...";
    }, 1500);

    // Setelah 3 detik, redirect ke halaman struk
    setTimeout(() => {
        window.location.href = "{{ route('public.checkout.struk', $transaction_id) }}";
    }, 3000);
</script>

</body>
</html>
