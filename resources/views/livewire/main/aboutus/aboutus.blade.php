<div>
    <section class="inner-header divider layer-overlay overlay-theme-colored-7"
        data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg">
        <div class="container pt-120 pb-60">
            <!-- Section Content -->
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="text-theme-colored2 font-36">Tentang Kami</h2>
                        <ol class="breadcrumb text-left mt-10 white">
                            <li><a href="/">Home</a></li>
                            <li class="active">Tentang Kami</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section About -->
    <section>
        <div class="container">
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <img class="img-fullwidth" src="{{ asset('storage/' . $aboutus->image) }}" alt="">
                    </div>
                    <div class="col-md-6">
                        <h2 class="text-uppercasetext-theme-colored mt-0 mt-sm-30">Tentang <span
                                class="text-theme-colored2">{{ $aboutus->text }}</span></h2>
                        <div class="double-line-bottom-theme-colored-2"></div>
                        {{ $aboutus->deskripsi }}
                    </div>
                    {{-- <div class="col-md-3">
                        <div class="top-course-thumb mt-sm-30">
                            <img class="img-fullwidth" src="{{ asset('assets/main') }}/images/about/2.jpg" alt="">
                            <div class="desc-box">
                                <h4 class="title">Admission for Spring</h4>
                                <h4 class="off">40% Off</h4>
                                <a href="#" class="signup text-theme-colored-2">Signup Now</a>
                            </div>
                        </div>
                    </div>
                    <a href="https://php.id/ref/40163" target="_blank"><img
                        src="{{ asset('assets/main/images/250x360.png') }}"></a> --}}
                </div>
            </div>
        </div>
    </section>

    <!-- Divider: Funfact -->
    <section class="layer-overlay overlay-theme-colored-9" data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg"
        data-parallax-ratio="0.7">
        <div class="container pt-90 pb-90">
            <div class="row mt-30">
                <div class="col-xs-12 col-sm-6 col-md-3 mb-md-50">
                    <div class="funfact">
                        <i class="pe-7s-user mb-20 text-theme-colored2"></i>
                        <h2 data-animation-duration="2000" data-value="{{ $total }}"
                            class="animate-number text-white font-38 font-weight-400 mt-0 mb-15">0</h2>
                        <h5 class="text-white text-uppercase">Jumlah Lulusan</h5>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3 mb-md-50">
                    <div class="funfact">
                        <i class="pe-7s-study mb-20 text-theme-colored2"></i>
                        <h2 data-animation-duration="2000" data-value="{{ $kuliah }}"
                            class="animate-number text-white font-38 font-weight-400 mt-0 mb-15">0</h2>
                        <h5 class="text-white text-uppercase">Melanjutkan Kuliah</h5>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3 mb-md-50">
                    <div class="funfact">
                        <i class="pe-7s-monitor mb-20 text-theme-colored2"></i>
                        <h2 data-animation-duration="2000" data-value="{{ $kerja }}"
                            class="animate-number text-white font-38 font-weight-400 mt-0 mb-15">0</h2>
                        <h5 class="text-white text-uppercase">Melanjutkan Kerja</h5>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3 mb-md-50">
                    <div class="funfact">
                        <i class="pe-7s-notebook mb-20 text-theme-colored2"></i>
                        <h2 data-animation-duration="2000" data-value="{{ $wirausaha }}"
                            class="animate-number text-white font-38 font-weight-400 mt-0 mb-15">0</h2>
                        <h5 class="text-white text-uppercase">Jumlah Berwirausaha</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
