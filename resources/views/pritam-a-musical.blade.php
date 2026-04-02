@extends('layouts.master')
@section('page', 'PRITAM - A MUSICAL')
@section('canonical', 'https://cinemaonstage.com/pritam-a-musical')

@section('content')
    <div id="carouselExampleControls" class="carousel slide carousel_home" data-ride="carousel" data-interval="3000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="d-block w-100 lazy lazy img-responsive" src="{{ asset('assets/img/LANDSCAPE.jpg') }}"
                    alt="First slide">
            </div>
        </div>
    </div>

    <div class="about_show bg_color_sec" style="padding-top:50px; padding-bottom:50px;  background-color: #f2f2f2;">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-30">
                    <h1 class="ibm-plex" style="">Cinema On Stage presents Celebration of Bollywood Music.</h1>
                </div>
            </div>
            <div class="row align-items-start">
                <!-- Image Section -->
                <div class="col-md-6 ">
                    <div class="image-container" style="position: relative;">
                        <img src="{{ asset('assets/img/LANDSCAPE.jpg') }}" alt="Pritam Musical"
                            class="img-fluid rounded shadow-lg">
                        <div class="overlay"
                            style="position: absolute; top: 0; bottom: 0; left: 0; right: 0; background-color: rgba(0, 0, 0, 0.3); display: flex; justify-content: center; align-items: center;">
                            <h2 style="font-size: 2rem; color: white; font-weight: 700;">PRITAM - A MUSICAL</h2>
                        </div>
                    </div>
                    <p class="my-3 d-block d-lg-none">
                        "<strong>Pritam: A Musical</strong>" is a 2025 North American concert tour featuring the acclaimed
                        music composer
                        Pritam and a lineup of singers, including Arunita Kanjilal, Nakash Aziz, and Nikhita Gandhi.
                    </p>
                </div>

                <div class="col-md-6 fadeInUp mb-4 margin_top">
                    {{-- <div class ="row"> --}}
                    <p class="mb-3 d-none d-lg-block">
                        "<strong>Pritam: A Musical</strong>" is a 2025 North American concert tour featuring the acclaimed
                        music composer
                        Pritam and a lineup of singers, including Arunita Kanjilal, Nakash Aziz, and Nikhita Gandhi.
                    </p>
                    <div class ="d-flex flex-wrap gap-3 shows-location-container">
                        <div class="p-4 flex-fill shows-location orange-border">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <h2 style="color: #f35c00;">10</h2>
                                </div>
                                <div>
                                    <b class="text-black">OCTOBER</b>
                                    <p>NEW JERSEY</p>
                                </div>
                            </div>
                            <div class="text-black">
                                CURE INSURANCE ARENA
                            </div>
                        </div>
                        <div class="p-4 flex-fill shows-location orange-border">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <h2 style="color: #f35c00;">16</h2>
                                </div>
                                <div>
                                    <b class="text-black">OCTOBER</b>
                                    <p>HOUSTON</p>
                                </div>
                            </div>
                            <div class="text-black">
                                ARENA THEATRE
                            </div>
                        </div>
                        <div class="p-4 flex-fill shows-location orange-border">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <h2 style="color: #f35c00;">18</h2>
                                </div>
                                <div>
                                    <b class="text-black">OCTOBER</b>
                                    <p>SAN JOSE</p>
                                </div>
                            </div>
                            <div class="text-black">
                                CENTER FOR PERFORMING ARTS
                            </div>
                        </div>
                        <div class="p-4 flex-fill shows-location orange-border">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <h2 style="color: #f35c00;">19</h2>
                                </div>
                                <div>
                                    <b class="text-black">OCTOBER</b>
                                    <p>LOS ANGELES</p>
                                </div>
                            </div>
                            <div class="text-black">
                                DOLBY THEATRE
                            </div>
                        </div>
                    </div>
                    <div style="margin-top: 30px;">
                        <a href="https://www.boletosexpress.com/pritam-a-musical/84684/" class=" monstarat "
                            style=" padding:10px; color:white; border-radius: 0.375rem; border-radius:2px; background-color:#f35c00;letter-spacing:2px;">Book
                            Now <i class="fa-light fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('extrajs')
@endsection
