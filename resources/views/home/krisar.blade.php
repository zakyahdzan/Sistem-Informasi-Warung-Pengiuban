@include('home.layouts.header')

<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Kritik & Saran</h2>
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Kritik Saran</li>
                </ol>
            </div>
        </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Contact Us Section ======= -->
    <section id="contact-us" class="contact-us">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="col-lg-12">
                <h3>Kritik & Saran</h3>
                <p>Kritik dan Saran yang Anda berikan akan sangat berguna untuk peningkatan kualitas dari usaha kami.</p>
                
                <form action="{{ url('saran/add') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror" id="nama_pelanggan" placeholder="Nama Anda" required>
                            @error('nama_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 form-group mt-3 mt-md-0">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" placeholder="Email" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <textarea class="form-control @error('saran') is-invalid @enderror" name="saran" rows="8" placeholder="Kritik & Saran" required></textarea>
                        @error('saran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <br>
                    <div class="text-center"><button class="btn btn-primary" type="submit">Kirim Kritik & Saran</button></div>
                </form>
            </div>
        </div>
    </section><!-- End Contact Us Section -->

</main><!-- End #main -->

@include('home.layouts.footer')
