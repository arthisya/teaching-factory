@include('Menu.header')



<!-- Page Header Start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Shop</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active text-white">Katalog</li>
    </ol>
</div>
<!-- Page Header End -->

<!-- Produk Per Prodi (Versi Baru Fresh Fruits Shop) Start -->
<div class="container-fluid fruite py-5">
    <div class="container py-5">
        <h1 class="mb-4">Katalog Produk</h1>

        <div class="row g-4">

            <!-- SEARCH + SORTING -->
            <div class="col-lg-12">
                <div class="row g-4">
                    <div class="col-xl-3">
                        <div class="input-group w-100 mx-auto d-flex">
                            <input type="search" class="form-control p-3" placeholder="Cari produk..." id="searchInput">
                            <span class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                    </div>

                    <div class="col-6"></div>

                    <div class="col-xl-3">
                        <div class="bg-light ps-3 py-3 rounded d-flex justify-content-between mb-4">
                            <label for="sortProduk">Urutkan:</label>
                            <select id="sortProduk" class="border-0 form-select-sm bg-light me-3">
                                <option value="">Default</option>
                                <option value="az">Nama A-Z</option>
                                <option value="za">Nama Z-A</option>
                                <option value="newest">Produk Terbaru</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- SIDEBAR KATEGORI PRODI -->
                    <div class="col-lg-3">
                        <div class="row g-4">

                            <!-- Kategori Prodi -->
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <h4>Prodi</h4>
                                    <ul class="list-unstyled fruite-categorie">

                                        <li>
                                            <div class="d-flex justify-content-between fruite-name">
                                                <a href="#" class="filter-prodi" data-id="all">
                                                    <i class="fas fa-book me-2"></i> Semua Prodi
                                                </a>
                                                <span>({{ $produk->count() }})</span>
                                            </div>
                                        </li>

                                        @foreach ($prodi as $p)
                                            <li>
                                                <div class="d-flex justify-content-between fruite-name">
                                                    <a href="#" class="filter-prodi" data-id="{{ $p->prod_id }}">
                                                        <i class="fas fa-book me-2"></i>{{ $p->nama_prod }}
                                                    </a>
                                                    <span>({{ $produk->where('prod_id', $p->prod_id)->count() }})</span>
                                                </div>
                                            </li>
                                        @endforeach

                                    </ul>
                                </div>
                            </div>

                            <!-- Filter Harga -->
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <h4 class="mb-2">Harga</h4>
                                    <input type="range" class="form-range w-100" id="rangeInput" min="0" max="10000000" value="0"
                                           oninput="amount.value=this.value">
                                    <output id="amount">0</output>
                                </div>
                            </div>

                            <!-- Banner -->
                           <div class="col-lg-12"></div>
                        </div>
                    </div>

                    <!-- LIST PRODUK -->
                    <div class="col-lg-9">
                       <div class="row g-4 justify-content-center" id="produkContainer">


                            @foreach ($produk as $item)
                               <div class="col-md-6 col-lg-6 col-xl-4 produk-item"
                                    data-prodi="{{ $item->prod_id }}"
                                    data-name="{{ strtolower($item->nama_produk) }}"
                                    data-date="{{ $item->created_at }}"
                                    data-price="{{ $item->harga }}">
                                    <div class="rounded position-relative fruite-item">
                                        <div class="fruite-img">
                                            @if ($item->gambar->count() > 0)
                                                <img src="{{ asset('storage/' . $item->gambar->first()->gambar) }}"
                                                     class="img-fluid w-100 rounded-top"
                                                     style="height: 220px; object-fit: cover;">
                                            @else
                                                <img src="{{ asset('assets/img/temp.jpg') }}"
                                                     class="img-fluid w-100 rounded-top"
                                                     style="height: 220px; object-fit: cover;">
                                            @endif
                                        </div>

                                        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                            <h4 class="produk-nama">{{ $item->nama_produk }}</h4>

                                            <p>{{ Str::limit($item->deskripsi, 60) }}</p>

                                      <p class="text-dark fw-bold mb-2">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </p>


                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                <a href="{{ route('katalog.show', $item->produk_id) }}"
                                                   class="btn border border-secondary rounded-pill px-3 text-primary">
                                                    <i class="fa fa-arrow-right me-2 text-primary"></i> Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
<!-- Produk Per Prodi (Versi Baru) End -->

<script>
    // FILTER PRODI
    document.querySelectorAll('.filter-prodi').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            let id = this.dataset.id;

            document.querySelectorAll('.produk-item').forEach(item => {
                item.style.display =
                    (id === "all" || item.dataset.prodi === id)
                        ? "block"
                        : "none";
            });
        });
    });

    // SEARCH PRODUK
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        document.querySelectorAll('.produk-item').forEach(item => {
            let nama = item.querySelector('.produk-nama').innerText.toLowerCase();
            item.style.display = nama.includes(value) ? "block" : "none";
        });
    });
</script>
<script>
document.getElementById('sortProduk').addEventListener('change', function () {
    let value = this.value;

    let container = document.getElementById('produkContainer');
    let items = Array.from(container.querySelectorAll('.produk-item'));

    if (value === 'az') {
        items.sort((a, b) =>
            a.dataset.name.localeCompare(b.dataset.name)
        );
    }
    else if (value === 'za') {
        items.sort((a, b) =>
            b.dataset.name.localeCompare(a.dataset.name)
        );
    }
    else if (value === 'newest') {
        items.sort((a, b) =>
            new Date(b.dataset.date) - new Date(a.dataset.date)
        );
    }
    else {
        // Default → return ke urutan original
        items.sort((a, b) =>
            a.dataset.price - b.dataset.price
        );
    }

    // Render ulang
    container.innerHTML = "";
    items.forEach(item => container.appendChild(item));
});
</script>
<script>
    // FILTER HARGA DARI SLIDER
    document.getElementById('rangeInput').addEventListener('input', function () {
        let maxHarga = parseInt(this.value);

        document.querySelectorAll('.produk-item').forEach(item => {
            let harga = parseInt(item.dataset.price);

            if (harga <= maxHarga) {
                item.style.display = "block";
            } else {
                item.style.display = "none";
            }
        });
    });
</script>
<script>
    // Format Rupiah
    function formatRupiah(angka) {
        return "Rp " + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Debounce agar tidak lag
    function debounce(func, delay) {
        let timer;
        return function () {
            clearTimeout(timer);
            timer = setTimeout(func, delay);
        };
    }

    const rangeInput = document.getElementById('rangeInput');
    const amountOutput = document.getElementById('amount');

    function filterByPrice() {
        let maxHarga = parseInt(rangeInput.value);
        amountOutput.textContent = formatRupiah(maxHarga);

        document.querySelectorAll('.produk-item').forEach(item => {
            let harga = parseInt(item.dataset.price);
            item.style.display = harga <= maxHarga ? "block" : "none";
        });
    }

    // Dipicu setelah user berhenti geser slider (300ms)
    rangeInput.addEventListener('input', debounce(filterByPrice, 300));

    // Set awal
    amountOutput.textContent = formatRupiah(rangeInput.value);
</script>


@include('Menu.footer')
