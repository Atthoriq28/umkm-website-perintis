<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - {{ $profile->business_name ?? 'UMKM Website' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <header class="bg-primary text-white text-center py-4 mb-4">
        <h1>{{ $profile->business_name ?? 'Nama Toko Belum Diatur' }}</h1>
        <p class="mb-0">Katalog Produk Resmi</p>
    </header>

    <div class="container">
        <div class="row">
            @foreach($products as $product)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-sm">Kategori: {{ $product->category->name }}</span>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                        
                        <h4 class="text-success fw-bold mb-3">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h4>
                        
                        <div class="mt-auto">
                            @php
                                // Membuat format pesan otomatis untuk WA
                                $pesan = "Halo admin " . ($profile->business_name ?? 'Toko') . ", saya ingin memesan produk: *" . $product->name . "*. Apakah masih tersedia?";
                                $linkWa = "https://wa.me/" . ($profile->whatsapp_number ?? '') . "?text=" . urlencode($pesan);
                            @endphp
                            
                            <a href="{{ $linkWa }}" target="_blank" class="btn btn-success w-100">
                                Beli via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>