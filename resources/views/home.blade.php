<!-- pangggil file template -->
@extends('template.app')

<!-- ngisi yield -->
@section('content')
@if(Session::get('success'))
{{-- Auth::user()->field : mengambil data orng yg login, field dari filliable model user --}}
<div class="alert alert-success w-100">{{ Session::get('success')}} <b>Selamat datang, {{Auth::user()->name}}</b></div>

@endif
@if (Session::get('logout'))
    <div class="alert alert-warning">{{ Session::get('logout') }}</div>
@endif
   <div class="dropdown">
      <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button" data-bs-toggle="dropdown"
         aria-expanded="false">
         <i class="fas fa-location-dot me-2"></i>Bogor
      </button>
      <ul class="dropdown-menu w-100">
         <li><a class="dropdown-item" href="#">Bogor</a></li>
         <li><a class="dropdown-item" href="#">Jakarta</a></li>
         <li><a class="dropdown-item" href="#">Bandung</a></li>
      </ul>
   </div>
    <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://asset.tix.id/microsite_v2/b22d9c49-daf9-492f-86fc-d4124bf51b22.webp" class="d-block w-100" alt="foto 1">
            </div>
            <div class="carousel-item">
                <img src="https://asset.tix.id/microsite_v2/d842f522-a26e-4d1b-8096-9e09a73480f5.webp" class="d-block w-100" alt="foto 2">
            </div>
            <div class="carousel-item">
                <img src="https://asset.tix.id/microsite_v2/67587cfd-629d-4ae5-b962-a533428ad56e.webp" class="d-block w-100" alt="foto 3">
            </div>
            <div class="carousel-item">
                <img src="https://asset.tix.id/microsite_v2/e181b156-5197-425e-adba-341e86d487c5.webp" class="d-block w-100" alt="foto 4">
            </div>
            <div class="carousel-item">
                <img src="https://asset.tix.id/microsite_v2/176eb6e3-fb38-43f7-9eef-759fed811ce3.webp" class="d-block w-100" alt="foto 5">
            </div>
        </div>
        </div>

   <div class="container my-3">
      <div class="d-flex justify-content-between align-items-center w-100">
         <div class="mt-3">
            <h5>
               <i class="fa-solid fa-clapperboard"></i> Sedang tayang
            </h5>
         </div>
         <div>
            <a href="{{ route('home.movies.active') }}" class="btn btn-warning rounded-pill">Semua</a>
         </div>
      </div>
      <div class="d-flex my-3 gap-2">
         <a href="{{ route('home.movies.active')}}" class="btn btn-outline-primary rounded-pill" style="padding: 5px 10px !important"><small>Semua Film</small></a>
         <a href="" class="btn btn-outline-primary rounded-pill" style="padding: 5px 10px !important"><small>XXI</small></a>
         <a href="" class="btn btn-outline-primary rounded-pill" style="padding: 5px 10px !important"><small>CGV</small></a>
         <a href="" class="btn btn-outline-primary rounded-pill" style="padding: 5px 10px !important"><small>Cinepolis</small></a>
      </div>
      <div class="d-flex justify-content-center gap-2 my-3">
            @foreach ($movies as $movie)
            <div class="card" style="width: 13m;">
                <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}" style="height: 300px; onbject-fit: cover;">
                <div class="card-body" style="padding: 0 !important">
                    <p class="card-text text-center py-2"><a href="{{ route('schedules.detail', $movie->id) }}" class="text-warning"><b>Beli Tiket</b></a></p>
                </div>
            </div>
            @endforeach
      </div>
   </div>
   <footer class="bg-body-tertiary text-center text-lg-start mt-5">
      <!-- Copyright -->
       <div class="text-center p-3" style="background-color: rgba(0,0,0,0.05);">colo
         © 2025 Copyright:
         <a class="text-body" href="">TixID</a>
       </div>
   </footer>
@endsection
