@extends('layouts.app')


@section('title')
    Detail Paket Travel
@endsection

@section('content')
<main>
    <section class="section-details-header"></section>
      <section class="section-details-content">
        <div class="container">
          <div class="row">
            <div class="col p-0">
              <nav>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item active">Paket Travel</li>
                  <li class="breadcrumb-item">Details</li>
                </ol>
              </nav>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-8 pl-lg-4 bg-white border-radius-3">
              <h1>{{ $item->title }}</h1>
                <p>{{ $item->location }}</p>

              @php
                $galleryImages = $item->galleries
                    ->filter(function ($gallery) {
                        return Storage::disk('public')->exists($gallery->image);
                    })
                    ->map(function ($gallery) {
                        return Storage::url($gallery->image);
                    })
                    ->values()
                    ->toBase();

                foreach (range(1, 4) as $imageNumber) {
                    if ($galleryImages->count() >= 4) {
                        break;
                    }

                    $fallbackImage = asset('frontend/images/Popular'.$imageNumber.'.jpg');
                    if (!$galleryImages->contains($fallbackImage)) {
                        $galleryImages->push($fallbackImage);
                    }
                }
              @endphp

              @if ($galleryImages->count())
                <div class="gallery">
                    <div class="xzoom-container">
                    <img src="{{ $galleryImages->first() }}" class="xzoom" id="xzoom-default" xoriginal="{{ $galleryImages->first() }}">
                    </div>
                    <div class="xzoom-thumbs">
                    @foreach ($galleryImages as $galleryImage)
                    <a href="{{ $galleryImage }}" >
                      <img src="{{ $galleryImage }}" class="xzoom-gallery" width="128" xpreview="{{ $galleryImage }}">
                      </a>
                      @endforeach

                    </div>
                  </div>

                @endif

              <h2>Tentang Wisata</h2>
                    <p>{!! $item->about !!}</p>
              <div class="features row">
                <div class="col-md-4 pb-1" >
                  <div class="description">
                    <img src="/frontend/images/icon-event.png" alt="" class="featured-image">
                    <div class="description">
                    <h3>Featured Events</h3>
                      <p>{{ $item->featured_event }}</p>
                      </div>
                  </div>
                </div>
                <div class="col-md-4 pb-1 border-left">
                  <div class="description">
                    <img src="/frontend/images/icon-language.png" alt="" class="featured-image">
                    <div class="description">
                    <h3>Languages</h3>
                      <p>{{ $item->language }}</p>
                      </div>
                  </div>
                </div>
                <div class="col-md-4 pb-1 border-left">
                  <div class="description">
                    <img src="/frontend/images/icon-food.png" alt="" class="featured-image">
                   <div class="description">
                    <h3>Food</h3>
                      <p>{{ $item->foods }}</p>
                      </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col lg-4 pt-15 pr--5 mt-sm-5 mt-lg-0 mb-sm-3 mb-lg-0 mt-md-5">
              <div class="card card-details card-right py-5 ">
                <h2>Members are going</h2>
                <div class="members my-2">
                  <img src="/frontend/images/members1.png" class="members-image mr-1">
                  <img src="/frontend/images/members2.png" class="members-image mr-1">
                  <img src="/frontend/images/members3.png" class="members-image mr-1">
                  <img src="/frontend/images/members4.png" class="members-image mr-1">
                  <img src="/frontend/images/members5.png" class="members-image mr-1">
                </div>
                <hr />
                <h2>Trip Information</h2>
                <table class="trip-informations">
                  <tr>
                    <th width="50%">Date Of Departure</th>
                      <td width="50%" class="text-right">{{ \Carbon\Carbon::parse($item->departured_date)->format('F j, Y')}}</td>
                  </tr>
                  <tr>
                    <th width="50%">Duration</th>
                      <td width="50%" class="text-right">{{ $item->duration }}</td>
                  </tr>
                  <tr>
                    <th width="50%">Type Of Trip</th>
                      <td width="50%" class="text-right">{{ $item->type }}</td>
                  </tr>
                  <tr>
                    <th width="50%">Price</th>
                      <td width="50%" class="text-right">${{ $item->price }}.00/person</td>
                  </tr>

                </table>
              </div>
                <div class="join-container">
                @auth
                    <form action="{{ route('checkout_process', $item->id) }}" method="post">
                        @csrf
                        <button class="btn btn-block btn-join-now mt-3 py 2" type="submit">
                            Join Now
                        </button>
                    </form>
                @endauth
                @guest
                <a href="{{ route('register', [], false) }}" class="btn btn-block btn-join-now mt-3 py-2">
                    Register to Join
                  </a>
                @endguest
                </div>
              </div>
          </div>
        </div>
      </section>
  </main>
@endsection

@push('prepend-style')
    <link rel="stylesheet" href="/frontend/libraries/xzoom/xzoom.css">
@endpush

@push('addon-script')
<script src="/frontend/libraries/xzoom/xzoom.min.js"></script>
<script>
  $(document).ready(function() {
    $('.xzoom, .xzoom-gallery').xzoom({
      zoomWidth : 500,
      title : false,
      tint: '#333',
      Xoffset : 15
    });
  });
</script>

@endpush
