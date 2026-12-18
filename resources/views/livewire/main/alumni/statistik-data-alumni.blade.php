<div>
    <section class="inner-header divider layer-overlay overlay-theme-colored-7"
        data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg">
        <div class="container pt-120 pb-60">
            <!-- Section Content -->
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="text-theme-colored2 font-36">Statistik Daata Alumni</h2>
                        <ol class="breadcrumb text-left mt-10 white">
                            <li><a href="/home">Home</a></li>
                            <li class="active">Statistik Daata Alumni</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <div class="heading-line-bottom">
                <h4 class="heading-title">Statistik Data Alumni</h4>
            </div>
            <div class="row">
                @foreach ($alumni as $item)
                    <div class="col-md-3">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h3 class="panel-title">{{ $item->tahun_lulus }}</h3>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6">Alumni</div>
                                    <div class="col-md-6 text-right"><i class="fa fa-university"></i> <span>{{ $item->total }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
