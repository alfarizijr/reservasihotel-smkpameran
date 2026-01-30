@extends('layouts.app')
@section('content')
@section('title','Dashboard')

<main>
  <section class="py-5 text-center container">
    <div class="row py-lg-5">
      <div class="col-lg-6 col-md-8 mx-auto">
        <img src="{{ asset('templates/backend/Bootstrap') }}/dist/img/hotel1.png"  height="100px" width="100px" alt="">
        <h1 class="fw-light">Hotel Idaman</h1>
        <p class="lead text-muted">Mau Liburan ?, Tapi takut harga hotel tidak sesuai harapan?<br>
          Perkenalkan, Hotel Idaman<br>
          Dalam hitungan menit anda dapat memesan hotel secara online dan tidak perlu ribet</p>
          <p>
            <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Mulai Reservasi Sekarang </a>
          </p>

        

        <div class="card-admin">
            @if(Auth::user()->level == 'Administrator')
            <a href="{{ route('users.index') }}" class="btn btn-primary my-2">Daftar Pengguna</a>
            @endif

            @if(Auth::user()->level != 'Guest')
            <a href="{{ route('fasilitaskamar.index') }}" class="btn btn-primary">Fasilitas Kamar</a>
            @endif

          </div>
      </div>
    </div>
  </section>
<div class="card-body">
  <div class="album py-5 bg-light">
    <div class="container">

      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
        <div class="col">
          <div class="card shadow-sm">
            <img src="standar.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Standard Room</b></h5>
              <p class="card-text">Standard room merupakan kamar hotel yang paling basic dan harganya juga terjangkau. Bagi Anda yang sedang mencari hunian, mungkin bisa mengaplikasikan desain kamar hotel standard room pada rumah Anda nantinya supaya lebih betah di rumah.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card shadow-sm">
            <img src="superior.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Superior Room</b></h5>
              <p class="card-text">Di atas kamar hotel standard, ada kamar superior room. Jenis kamar ini sedikit lebih baik dibandingkan dengan kamar standard. Hal ini tampak dari fasilitas yang diberikan. Seperti adanya interior kamar, pemandangan yang dapat dilihat dari kamar, dan lainnya.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm">
            <img src="deluxe.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Deluxe Room</b></h5>
              <p class="card-text">Kamar hotel deluxe room memiliki harga yang lebih tinggi dibandingkan dua jenis kamar sebelumnya. Hal ini tampak dari ukuran kamar yang lebih besar, serta interior kamar yang terkesan lebih mewah. Pengunjung juga bisa memilih kasur yang diinginkan, yaitu double bed atau twin bed.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card shadow-sm">
            <img src="twin.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Twin Room</b></h5>
              <p class="card-text">Seperti namanya, kamar twin room menyajikan dua tempat tidur ukuran single yang terpisah. Jenis kamar ini sangat cocok digunakan untuk pasangan, suami isteri, menginap bersama teman, atau keluarga kecil dengan dua anak.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm">
            <img src="single.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Single Room</b></h5>
              <p class="card-text">Selain standard room, jenis kamar single room merupakan kamar paling umum. Kamar hotel ini menyajikan satu single bed, sofa, dan kamar mandi dengan ukuran yang tidak terlalu besar. Biasanya, jenis kamar ini menjadi favorit backpacker dan pelancong tunggal karena harganya yang murah dan fasilitasnya yang cukup untuk satu orang.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm">
            <img src="double.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Double Room</b></h5>
              <p class="card-text">Apabila ingin menginap di hotel dengan kamar yang lebih nyaman dan fasilitas yang baik, jenis double room bisa menjadi pilihan. Kamar ini umumnya mempunyai kasur yang besar, semisal king size. Selain itu, kamar double room juga sangat cocok untuk pasangan.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card shadow-sm">
            <img src="family.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Family Room</b></h5>
              <p class="card-text">Kalau bepergian bersama dengan keluarga dengan anggota keluarga yang banyak atau teman-teman, kamar family room adalah pilihan yang tepat. Dari ukurannya, kamar ini jauh lebih luas dibandingkan kamar lainnya. Biasanya kamar hotel family room ini terdiri dari satu tempat tidur ukuran king size dan satu tempat tidur ukuran yang lebih kecil. Tentu saja, menambah tempat tidur juga bisa dilakukan.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm">
            <img src="juniorsuite.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Junior Suite Room</b></h5>
              <p class="card-text">Yang membedakannya dengan kamar lainnya, kamar hotel junior suite adalah memiliki ruang tamu. Meski begitu, ruang tamunya ada di satu ruangan dengan tempat tidur. Karena fasilitasnya itu, harganya juga tentu berbeda dengan kamar lain yang tidak mempunyai ruang tamu.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm">
            <img src="presidental.webp" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><b>Presidential Suite Room</b></h5>
              <p class="card-text">Presidential suite room merupakan jenis kamar paling bagus dan paling mahal. Mempunyai fasilitas yang sangat lengkap, mulai dari ruang tamu, dapur, ruang makan, teras, hingga menyajikan pemandangan terbaik, tidak heran kalau presidential suite tidak tersedia di semua hotel berbintang.</p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                  <a href="{{ route('reservasi.create') }}" class="btn btn-primary my-2">Pesan </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</main>
@endsection


