@include('Menu.header')

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Detail Product</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active text-white"><a href="{{ route('katalog') }}">Katalog</a></li>
        <li class="breadcrumb-item active text-white">Detail</li>
    </ol>
</div>

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 p-4">

        <div class="row g-4 align-items-start">

            <div class="col-lg-5">
                <div class="border rounded overflow-hidden">
                    <img src="{{ asset('storage/' . $produk->gambar->first()->gambar) }}"
                        class="img-fluid w-100 rounded" alt="">
                </div>
            </div>

            <div class="col-lg-7">

                <h3 class="fw-bold">{{ $produk->nama_produk }}</h3>

                <span class="badge bg-primary mb-3">
                    {{ $produk->kategori ?? 'Tidak ada kategori' }}
                </span>

                @php
                    $status = strtolower($produk->status_ketersediaan ?? '');
                    $warnaStatus = $status === 'tersedia' ? 'darkblue' : 'danger';
                @endphp

                <span class="badge bg-{{ $warnaStatus }} mb-3">
                    {{ ucfirst($produk->status_ketersediaan ?? 'Tidak diketahui') }}
                </span>

                <h4 class="fw-bold text-darkblue mb-3">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </h4>

               
                

                @if($produk->buat && $produk->buat->prod)
                    <p><b>Program Studi:</b> {{ $produk->buat->prod->nama }}</p>
                @endif

                <div class="card border-0 bg-light p-3 rounded-4 mt-3">
                    <h5 class="fw-bold">Pencipta</h5>
                    @if($produk->cipta->count())
                        <ul class="mt-2">
                            @foreach ($produk->cipta as $c)
                                <li>{{ $c->pencipta->nama_pencipta }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2">-</p>
                    @endif
                </div>

                <div class="card border-0 bg-light p-3 rounded-4 mt-3">
                    <h5 class="fw-bold">Mitra</h5>
                    @if($produk->kerjasama->count())
                        <ul class="mt-2">
                            @foreach ($produk->kerjasama as $k)
                                <li>{{ $k->mitra->nama_mitra }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2">-</p>
                    @endif
                </div>

                <div class="card border-0 bg-light p-3 rounded-4 mt-3">
                    <h5 class="fw-bold">Deskripsi Lengkap</h5>
                    <p class="mt-2">{{ $produk->deskripsi }}</p>
                </div>
                
                <div class="card border-0 bg-light p-3 rounded-4 mt-3">
                    <h5 class="fw-bold">Bukti Mitra</h5>

                    @if($produk->bukti)
                        <p class="mt-2">
                            <a href="{{ asset('storage/' . $produk->bukti->dokumen) }}" 
                            target="_blank" 
                            class="btn btn-danger btn-sm">
                                Lihat Bukti (PDF)
                            </a>
                        </p>
                    @else
                        <p class="mt-2">Tidak ada bukti</p>
                    @endif
                </div>

            </div>

        </div>

    </div>

</div>

<!-- FLOATING WHATSAPP BUTTON -->
<a href="https://wa.me/62{{ ltrim(preg_replace('/\D/', '', $produk->nomor_kontak), '0') }}"
   class="wa-floating" target="_blank" aria-label="Chat on WhatsApp">
    <img src="{{ asset('assets/img/WhatsAppButtonGreenLarge.svg') }}" alt="WhatsApp">
</a>


<style>
    .wa-floating {
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 9999;
    }

    .wa-floating img {

        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.25);
        transition: transform .2s;
    }

    .wa-floating:hover img {
        transform: scale(1.1);
    }
</style>
@include('Menu.footer')