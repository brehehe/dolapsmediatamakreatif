<div>
    <section class="inner-header divider layer-overlay overlay-theme-colored-7"
        data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg">
        <div class="container pt-120 pb-60">
            <!-- Section Content -->
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="text-theme-colored2 font-36">Galeri</h2>
                        <ol class="breadcrumb text-left mt-10 white">
                            <li><a href="/home">Home</a></li>
                            <li class="active">Galeri</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Grid 3 -->
    <section>
        <div class="container">
            <div class="section-content">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Portfolio Filter -->
                        <div class="portfolio-filter">
                            <a href="#" class="active" data-filter="*">All</a>
                            @foreach ($categorygallery as $item)
                                <a href="#{{ $item->slug }}" class=""
                                    data-filter=".{{ $item->slug }}">{{ $item->category }}</a>
                            @endforeach
                        </div>
                        <!-- End Portfolio Filter -->

                        <!-- Portfolio Gallery Grid -->
                        <div id="grid" class="gallery-isotope default-animation-effect grid-3 gutter clearfix">
                            <!-- Portfolio Item Start -->
                            @foreach ($galeri as $item)
                                <div class="gallery-item {{ $item->categorygallery->slug }}">
                                    <div class="thumb">
                                        <img class="img-fullwidth" src="{{ asset('storage/' . $item->foto) }}"
                                            alt="project" style="width: 260px;height: 200px;">
                                        <div class="overlay-shade"></div>
                                        <div class="icons-holder">
                                            <div class="icons-holder-inner">
                                                <div
                                                    class="styled-icons icon-sm icon-dark icon-circled icon-theme-colored">
                                                    <a data-lightbox="image"
                                                        href="{{ asset('storage/' . $item->foto) }}"><i
                                                            class="fa fa-plus"></i></a>
                                                    <a href="#"><i class="fa fa-link"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <a class="hover-link" data-lightbox="image"
                                            href="{{ asset('storage/' . $item->foto) }}">View
                                            more</a>
                                    </div>
                                </div>
                            @endforeach
                            <!-- Portfolio Item End -->
                        </div>
                        <!-- End Portfolio Gallery Grid -->

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
