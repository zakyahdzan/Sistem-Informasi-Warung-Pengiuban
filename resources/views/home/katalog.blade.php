@include('home.layouts.header')
<main id="main">

  <!-- ======= Breadcrumbs ======= -->
  <section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <h2>Menu</h2>
        <ol>
          <li><a href="{{ url('/') }}">Home</a></li>
          <li>Menu</li>
        </ol>
      </div>
    </div>
  </section><!-- End Breadcrumbs -->

  <!-- ======= Event List Section ======= -->
  <section id="event-list" class="event-list">
    <div class="container">
      <div class="row">
        @php
        // Data statis untuk contoh (tanpa database)
        $menus = [
          ['nama' => 'Nasi Goreng', 'detail' => 'Nasi goreng spesial dengan telur dan ayam.', 'harga' => '20.000', 'gambar' => 'nasi-goreng.jpg'],
          ['nama' => 'Mie Ayam', 'detail' => 'Mie ayam dengan pangsit dan sayuran.', 'harga' => '15.000', 'gambar' => 'mie-ayam.jpg'],
          ['nama' => 'Ayam Bakar', 'detail' => 'Ayam bakar dengan sambal khas.', 'harga' => '25.000', 'gambar' => 'ayam-bakar.jpg'],
          ['nama' => 'Sate Ayam', 'detail' => 'Sate ayam dengan bumbu kacang.', 'harga' => '30.000', 'gambar' => 'sate-ayam.jpg'],
        ];
        @endphp

        @foreach ($menus as $menu)
          <div class="col-md-3 d-flex align-items-stretch">
            <div class="card">
              <div class="card-img">
                <img style="object-fit: cover; height: 200px; width: 100%;" src="{{ asset('assets/dataresto/menu/' . $menu['gambar']) }}" alt="{{ $menu['nama'] }}">
              </div>
              <div class="card-body">
                <h5 class="card-title text-center">{{ $menu['nama'] }}</h5>
                <p class="fst-italic text-center">{{ $menu['detail'] }}</p>
                <p class="card-text text-center">Rp. {{ $menu['harga'] }}</p>
              </div>
            </div>
          </div>
        @endforeach

      </div>
    </div>
  </section><!-- End Event List Section -->

</main><!-- End #main -->
@include('home.layouts.footer')