@include('Menu.header')



<!-- Hero Start -->
<div class="container-fluid py-5 mb-5 hero-header d-flex align-items-center justify-content-center text-center">
    <div class="container py-5">
        <div class="row g-5 justify-content-center">
            <div class="col-lg-8">
                <h4 class="mb-3 text-white">Politeknik Caltex Riau</h4>
                <h1 class="mb-5 display-3 text-darkblue">Teaching Factory Politeknik Caltex Riau</h1>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Vesitable Shop Start-->
<div class="container-fluid vesitable py-5">
    <div class="container py-5">
        <h1 class="mb-0 text-darkblue">Produk Kami</h1>
        <div class="owl-carousel vegetable-carousel justify-content-center">

            @foreach ($produk as $item)
                <div class="border border-primary rounded position-relative vesitable-item"
                     style="overflow: hidden; border-radius: 12px;">

                 
                    <div class="vesitable-img"
                         style="width: 100%; height: 220px; overflow: hidden;
                                border-top-left-radius: 12px; border-top-right-radius: 12px;">

                        @if ($item->gambar->count() > 0)
                            <img src="{{ asset('storage/' . $item->gambar->first()->gambar) }}"
                                 alt="{{ $item->nama_produk }}"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <img src="{{ asset('assets/img/temp.jpg') }}"
                                 alt="No Image"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    </div>

                    <!-- BODY -->
                    <div class="p-4"
                         style="background: #fff; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                        <h4>{{ $item->nama_produk }}</h4>
                        <p>{{ Str::limit($item->deskripsi, 60) }}</p>

                        <div class="d-flex justify-content-between flex-lg-wrap">

                            <p class="text-dark fs-8 fw-bold mb-2">
                                @foreach ($item->cipta as $c)
                                    {{ $c->pencipta->nama_pencipta }}
                                @endforeach
                            </p>

                           <a href="{{ route('katalog.show', $item->produk_id) }}" 
                            class="btn border border-secondary rounded-pill px-3 text-blue">
                                <i class="fa fa-arrow-right me-2 text-blue"></i> Detail
                            </a>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>
    </div>
</div>
<!-- Vesitable Shop End-->



<!-- Fruits Shop Start-->
<div class="container-fluid fruite py-5">
    <div class="container py-5">
        <div class="tab-class text-center">

            <div class="row g-4">
                <div class="col-lg-4 text-start">
                    <h1 class="text-darkblue">Prodi</h1>
                </div>
                <div class="col-lg-8 text-end">
                    <ul class="nav nav-pills d-inline-flex text-center mb-5">
                        <li class="nav-item">
                            <a class="d-flex m-2 py-2 px-auto bg-light rounded-pill active" data-bs-toggle="pill" href="#tab-1">
                                <span class="text-dark" style="width: 130px;">All Products</span>
                            </a>
                        </li>

                        @foreach ($prodi as $p)
                            <li class="nav-item">
                                <a class="d-flex m-2 py-2 px-3 bg-light rounded-pill" data-bs-toggle="pill"
                                    href="#prodi-{{ $p->prod_id }}">
                                    <span class="text-dark">{{ $p->nama_prod }}</span>
                                </a>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>


            <div class="tab-content">

                <!-- ALL PRODUCTS -->
                <div id="tab-1" class="tab-pane fade show active p-0">
                    <div class="row g-4">

                        @foreach ($produk as $item)
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="rounded position-relative fruite-item">

                                    <div class="fruite-img">
                                        @if ($item->gambar->count() > 0)
                                            <img src="{{ asset('storage/' . $item->gambar->first()->gambar) }}"
                                                class="img-fluid w-100 rounded-top object-fit-cover" style="height: 220px;">
                                        @else
                                            <img src="{{ asset('assets/img/temp.jpg') }}"
                                                class="img-fluid w-100 rounded-top object-fit-cover" style="height: 220px;">
                                        @endif
                                    </div>

                                    <div class="p-4 border border-primary border-top-0 rounded-bottom">
                                        <h4>{{ $item->nama_produk }}</h4>
                                        <p>{{ Str::limit($item->deskripsi, 60) }}</p>

                                        <div class="d-flex justify-content-between flex-lg-wrap">
                                            <p class="text-dark fs-5 fw-bold mb-2">
                                                {{ $item->penciptas->pluck('nama_pencipta')->join(', ') ?: '-' }}
                                            </p>
                                            <a href="{{ route('katalog.show', $item->produk_id) }}" 
                                                class="btn border border-secondary rounded-pill px-3 text-blue">
                                                    <i class="fa fa-arrow-right me-2 text-blue"></i> Detail
                                                </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>


                <!-- FILTER PER PRODI -->
                @foreach ($prodi as $p)
                    <div id="prodi-{{ $p->prod_id }}" class="tab-pane fade p-0">
                        <div class="row g-4">

                            @php
                                $produkProdi = $produk->filter(fn($prod) => $prod->prod_id == $p->prod_id);
                            @endphp

                            @foreach ($produkProdi as $item)
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <div class="rounded position-relative fruite-item">

                                        <div class="fruite-img">
                                            @if ($item->gambar->count() > 0)
                                                <img src="{{ asset('storage/' . $item->gambar->first()->gambar) }}"
                                                    class="img-fluid w-100 rounded-top object-fit-cover" style="height: 220px;">
                                            @else
                                                <img src="{{ asset('assets/img/temp.jpg') }}"
                                                    class="img-fluid w-100 rounded-top object-fit-cover" style="height: 220px;">
                                            @endif
                                        </div>

                                        <div class="p-4 border border-primary border-top-0 rounded-bottom">
                                            <h4>{{ $item->nama_produk }}</h4>
                                            <p>{{ Str::limit($item->deskripsi, 60) }}</p>

                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                <p class="text-dark fs-5 fw-bold mb-2">
                                                    {{ $item->penciptas->pluck('nama_pencipta')->join(', ') ?: '-' }}
                                                </p>
                                                {{-- <a href="{{ route('produk.show', $item->produk_id) }}"
                                                    class="btn border border-secondary rounded-pill px-3 text-blue">
                                                    <i class="fa fa-arrow-right me-2 text-blue"></i> Detail
                                                </a> --}}
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endforeach

                            @if ($produkProdi->isEmpty())
                                <p class="text-center mt-4">Tidak ada produk untuk prodi {{ $p->nama_prod }}</p>
                            @endif

                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</div>
<!-- Fruits Shop End-->

@include('Menu.footer')