<div>
    <section id="reservation" class="parallax layer-overlay overlay-theme-colored-9" data-parallax-ratio="0.4">
        <div class="container">
            <div class="row">
                <div class="col-md-12 sm-text-center">
                    <h3 class="text-white mt-30 mb-0">Jumlah Alumni Lulusan</h3>
                    <h2 class="text-theme-colored2 font-54 mt-0">Sampai Tahun {{ now()->year }}</h2>
                    <div class="row mt-30 sm-text-center">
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
            </div>
        </div>
    </section>
</div>
