<div>
    <section id="home">
        <div class="container-fluid p-0">
            @foreach ($header as $item)
                <div id="rev_slider_home_wrapper" class="rev_slider_wrapper" data-alias="news-gallery34"
                    style="margin:0px auto; background-color:#ffffff; padding:0px; margin-top:0px; margin-bottom:0px;">
                    <div id="rev_slider_home" class="rev_slider fullwidthabanner" style="display:none;"
                        data-version="5.0.7">
                        <ul>
                            <li data-index="rs-1" data-transition="fade" data-slotamount="default" data-easein="default"
                                data-easeout="default" data-masterspeed="default"
                                data-thumb="{{ asset('storage/'.$item->foto) ?? asset('assets/main/images/bg/bg1.jpg') }}" data-rotate="0"
                                data-fstransition="fade" data-saveperformance="off" data-title="Web Show"
                                data-description="">
                                <img src="{{ asset('storage/'.$item->foto) ?? asset('assets/main/images/bg/bg1.jpg') }}" alt=""
                                    data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat"
                                    data-bgparallax="10" class="rev-slidebg" data-no-retina>
                                <div class="tp-caption tp-shape tp-shapewrapper tp-resizeme rs-parallaxlevel-0 bg-theme-colored-transparent-4"
                                    id="slide-1-layer-1" data-x="['center','center','center','center']"
                                    data-hoffset="['0','0','0','0']" data-y="['middle','middle','middle','middle']"
                                    data-voffset="['0','0','0','0']" data-width="full" data-height="full"
                                    data-whitespace="normal" data-transform_idle="o:1;"
                                    data-transform_in="opacity:0;s:1500;e:Power3.easeInOut;"
                                    data-transform_out="opacity:0;s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                                    data-start="500" data-basealign="slide" data-responsive_offset="on"
                                    style="z-index: 5;background-color:rgba(0, 0, 0, 0.35);border-color:rgba(0, 0, 0, 1.00);">
                                </div>
                                <div class="tp-caption tp-resizeme rs-parallaxlevel-0 text-white text-uppercase font-roboto-slab font-weight-700"
                                    id="slide-1-layer-2" data-x="['center','center','center','center']"
                                    data-hoffset="['0','0','0','0']" data-y="['top','top','top','top']"
                                    data-voffset="['195','195','160','170']" data-fontsize="['58','48','42','36']"
                                    data-lineheight="['70','60','50','45']" data-fontweight="['800','700','700','700']"
                                    data-textalign="['center','center','center','center']"
                                    data-width="['700','650','600','420']" data-height="none" data-whitespace="normal"
                                    data-transform_idle="o:1;"
                                    data-transform_in="y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;s:1500;e:Power3.easeInOut;"
                                    data-transform_out="auto:auto;s:1000;e:Power3.easeInOut;"
                                    data-mask_in="x:0px;y:0px;s:inherit;e:inherit;"
                                    data-mask_out="x:0;y:0;s:inherit;e:inherit;" data-start="600" data-splitin="none"
                                    data-splitout="none" data-responsive_offset="on"
                                    style="z-index: 5; white-space: nowrap; font-weight:700;">Portal <span
                                        class="text-theme-colored2">{{ $item->text }}</span>
                                </div>
                                <div class="tp-caption tp-resizeme text-white rs-parallaxlevel-0" id="slide-1-layer-3"
                                    data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']"
                                    data-y="['top','top','top','top']" data-voffset="['275','260','220','220']"
                                    data-fontsize="['16','16',18',16']" data-lineheight="['24','24','24','24']"
                                    data-fontweight="['400','400','400','400']"
                                    data-textalign="['center','center','center','center']"
                                    data-width="['800','650','600','460']" data-height="none" data-whitespace="nowrap"
                                    data-transform_idle="o:1;"
                                    data-transform_in="y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;s:1500;e:Power3.easeInOut;"
                                    data-transform_out="auto:auto;s:1000;e:Power3.easeInOut;"
                                    data-mask_in="x:0px;y:0px;s:inherit;e:inherit;"
                                    data-mask_out="x:0;y:0;s:inherit;e:inherit;" data-start="700" data-splitin="none"
                                    data-splitout="none" data-responsive_offset="on"
                                    style="z-index: 5; white-space: nowrap;">
                                    {!! $item->deskripsi !!}
                                </div>
                            </li>
                        </ul>
                        <div class="tp-bannertimer tp-bottom"
                            style="height: 5px; background-color: rgba(255, 255, 255, 0.2);">
                        </div>
                    </div>
                </div>
            @endforeach
            <script type="text/javascript">
                var tpj = jQuery;
                var revapi34;
                tpj(document).ready(function() {
                    if (tpj("#rev_slider_home").revolution == undefined) {
                        revslider_showDoubleJqueryError("#rev_slider_home");
                    } else {
                        revapi34 = tpj("#rev_slider_home").show().revolution({
                            sliderType: "standard",
                            jsFileLocation: "js/revolution-slider/js/",
                            sliderLayout: "fullwidth",
                            dottedOverlay: "none",
                            delay: 5000,
                            navigation: {
                                keyboardNavigation: "on",
                                keyboard_direction: "horizontal",
                                mouseScrollNavigation: "off",
                                onHoverStop: "on",
                                touch: {
                                    touchenabled: "on",
                                    swipe_threshold: 75,
                                    swipe_min_touches: 1,
                                    swipe_direction: "horizontal",
                                    drag_block_vertical: false
                                },
                                arrows: {
                                    style: "zeus",
                                    enable: true,
                                    hide_onmobile: true,
                                    hide_under: 600,
                                    hide_onleave: true,
                                    hide_delay: 200,
                                    hide_delay_mobile: 1200,
                                    tmp: '<div class="tp-title-wrap">    <div class="tp-arr-imgholder"></div> </div>',
                                    left: {
                                        h_align: "left",
                                        v_align: "center",
                                        h_offset: 30,
                                        v_offset: 0
                                    },
                                    right: {
                                        h_align: "right",
                                        v_align: "center",
                                        h_offset: 30,
                                        v_offset: 0
                                    }
                                },
                                bullets: {
                                    enable: true,
                                    hide_onmobile: true,
                                    hide_under: 600,
                                    style: "metis",
                                    hide_onleave: true,
                                    hide_delay: 200,
                                    hide_delay_mobile: 1200,
                                    direction: "horizontal",
                                    h_align: "center",
                                    v_align: "bottom",
                                    h_offset: 0,
                                    v_offset: 30,
                                    space: 5,
                                    tmp: '<span class="tp-bullet-img-wrap"><span class="tp-bullet-image"></span></span>'
                                }
                            },
                            viewPort: {
                                enable: true,
                                outof: "pause",
                                visible_area: "80%"
                            },
                            responsiveLevels: [1240, 1024, 778, 480],
                            gridwidth: [1240, 1024, 778, 480],
                            gridheight: [600, 550, 500, 450],
                            lazyType: "none",
                            parallax: {
                                type: "scroll",
                                origo: "enterpoint",
                                speed: 400,
                                levels: [5, 10, 15, 20, 25, 30, 35, 40, 45, 50],
                            },
                            shadow: 0,
                            spinner: "off",
                            stopLoop: "off",
                            stopAfterLoops: -1,
                            stopAtSlide: -1,
                            shuffle: "off",
                            autoHeight: "off",
                            hideThumbsOnMobile: "off",
                            hideSliderAtLimit: 0,
                            hideCaptionAtLimit: 0,
                            hideAllCaptionAtLilmit: 0,
                            debugMode: false,
                            fallbacks: {
                                simplifyAll: "off",
                                nextSlideOnWindowFocus: "off",
                                disableFocusListener: false,
                            }
                        });
                    }
                });
            </script>
        </div>
    </section>

    <section id="blog">
        <div class="container pb-40">
            <div class="section-title">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="text-uppercase title">Rilis <span class="text-theme-colored2">Berita </span></h2>
                        <p class="text-uppercase mb-0">Lihat Semua Berita Terbaru</p>
                        <div class="double-line-bottom-theme-colored-2"></div>
                    </div>
                </div>
            </div>
            <div class="section-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="owl-carousel-3col owl-nav-top" data-nav="true">
                            @forelse ($blog->where('categoryblog_id', '1') as $item)
                                <div class="item">
                                    <article class="post clearfix mb-30">
                                        <div class="entry-header">
                                            <div class="post-thumb thumb">
                                                <img src="{{ asset('storage/' . $item->foto) }}"
                                                    style="width: 370px;height: 245px;" alt=""
                                                    class="img-responsive img-fullwidth">
                                            </div>
                                            <div
                                                class="entry-date media-left text-center flip bg-theme-colored border-top-theme-colored2-3px pt-5 pr-15 pb-5 pl-15">
                                                <ul>
                                                    <li class="font-16 text-white font-weight-600">{{ date('d', strtotime($item->created_at)) }}</li>
                                                    <li class="font-12 text-white text-uppercase">{{ date('M', strtotime($item->created_at)) }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="entry-content p-15">
                                            <div class="entry-meta media no-bg no-border mt-0 mb-10">
                                                <div class="media-body pl-0">
                                                    <div class="event-content pull-left flip">
                                                        <h4
                                                            class="entry-title text-white text-uppercase font-weight-600 m-0 mt-5">
                                                            <a href="/infoterbaru/{{ $item->categoryblog->slug }}/{{ $item->slug }}">{{ $item->judul }}</a>
                                                        </h4>
                                                        <ul class="list-inline">
                                                            <li><i class="fa fa-user-o mr-5 text-theme-colored2"></i>By
                                                                Admin</li>
                                                            <li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            {!! \Illuminate\Support\Str::limit($item->deskripsi, 35) !!}
                                            <a class="btn btn-default btn-flat font-12 mt-10 ml-5"
                                                href="/infoterbaru/{{ $item->categoryblog->slug }}/{{ $item->slug }}">
                                                View Details</a>
                                        </div>
                                    </article>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container pb-70">
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <img class="img-fullwidth maxwidth500" src="{{ asset('storage/' . $aboutus->image) }}" alt="">
                    </div>
                    <div class="col-md-6">
                        <h2 class="text-uppercasetext-theme-colored mt-0 mt-sm-30">About <span
                                class="text-theme-colored2">{{ $aboutus->text }}</span></h2>
                        <div class="double-line-bottom-theme-colored-2"></div>
                        <p>{{ $aboutus->deskripsi }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="reservation" class="parallax layer-overlay overlay-theme-colored-9"
        data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg" data-parallax-ratio="0.4">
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

    <section>
        <div class="container pb-50">
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <h3 class="text-uppercase line-bottom-theme-colored-2 mt-0 line-height-1"><i
                                class="fa fa-calendar mr-10"></i>Upcoming <span
                                class="text-theme-colored2">Events</span></h3>
                        @foreach ($event as $item)
                            <article>
                                <div class="event-block">
                                    <div class="event-date text-center">
                                        <ul class="text-white font-18 font-weight-600">
                                            <li class="border-bottom">{{ date('d', strtotime($item->tanggal)) }}
                                            </li>
                                            <li class="">{{ date('M', strtotime($item->tanggal)) }}
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="event-meta border-1px pl-40">
                                        <div class="event-content pull-left flip">
                                            <h4 class="event-title media-heading font-roboto-slab font-weight-700"><a
                                                    href="#">{{ $item->judul }}</a></h4>
                                            <span class="mb-10 text-gray-darkgray mr-10"><i
                                                    class="fa fa-clock-o mr-5 text-theme-colored2"></i> at
                                                {{ $item->waktu_mulai }} -
                                                {{ $item->waktu_selesai }}</span>
                                            <span class="text-gray-darkgray"><i
                                                    class="fa fa-map-marker mr-5 text-theme-colored2"></i>
                                                {{ $item->location }}</span>
                                            <p class="mt-5">{{ $item->deskripsi }}</p>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="col-md-6">
                        <h3 class="text-uppercase line-bottom-theme-colored-2 line-height-1 mt-0 mt-sm-30"><i
                                class="fa fa-question-circle-o mr-10"></i>Frequently Asked <span
                                class="text-theme-colored2">Questions</span></h3>
                        <div class="panel-group accordion-stylished-left-border accordion-icon-filled accordion-no-border accordion-icon-left accordion-icon-filled-theme-colored2"
                            id="accordion6" role="tablist" aria-multiselectable="true">
                            @foreach ($question as $item)
                                @if ($loop->first)
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headin{{ $item->id }}">
                                            <h6 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion6"
                                                    href="#collaps{{ $item->id }}" aria-expanded="true"
                                                    aria-controls="collaps{{ $item->id }}">
                                                    {{ $item->judul }}
                                                </a>
                                            </h6>
                                        </div>
                                        <div id="collaps{{ $item->id }}" class="panel-collapse collapse in"
                                            role="tabpanel" aria-labelledby="headin{{ $item->id }}">
                                            <div class="panel-body">
                                                {{ $item->deskripsi }}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="heading{{ $item->id }}">
                                            <h6 class="panel-title">
                                                <a class="collapsed" role="button" data-toggle="collapse"
                                                    data-parent="#accordion6" href="#collapse{{ $item->id }}"
                                                    aria-expanded="false" aria-controls="collapse{{ $item->id }}">
                                                    {{ $item->judul }}
                                                </a>
                                            </h6>
                                        </div>
                                        <div id="collapse{{ $item->id }}" class="panel-collapse collapse"
                                            role="tabpanel" aria-labelledby="heading{{ $item->id }}">
                                            <div class="panel-body">
                                                {{ $item->deskripsi }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery">
        <div class="container">
            <div class="section-title">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="text-uppercase title">Galeri <span class="text-theme-colored2">Alumni</span></h2>
                        <p class="text-uppercase mb-0">Gambar Kegiatan / Pembelajaran Alumni</p>
                        <div class="double-line-bottom-theme-colored-2"></div>
                    </div>
                </div>
            </div>
            <div class="section-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="portfolio-filter font-alt align-center">
                            <a href="#" class="active" data-filter="*">All</a>
                            @foreach ($categorygallery as $item)
                                <a href="#{{ $item->slug }}" class=""
                                    data-filter=".{{ $item->slug }}">{{ $item->category }}</a>
                            @endforeach
                        </div>
                        <div id="grid" class="gallery-isotope default-animation-effect grid-4 gutter clearfix">
                            @foreach ($gallery as $item)
                                <div class="gallery-item {{ $item->categorygallery->slug }}">
                                    <div class="thumb">
                                        <img class="img-fullwidth" src="{{ asset('storage/' . $item->foto) }}"
                                            style="width: 260px;height: 200px;" alt="project">
                                        <div class="overlay-shade"></div>
                                        <div class="icons-holder">
                                            <div class="icons-holder-inner">
                                                <div
                                                    class="styled-icons icon-sm icon-bordered icon-circled icon-theme-colored2">
                                                    <a data-lightbox="image" href="images/gallery/1.jpg"><i
                                                            class="fa fa-plus"></i></a>
                                                    <a href="#"><i class="fa fa-link"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <a class="hover-link" data-lightbox="image"
                                            href="images/gallery/1.jpg">View
                                            more</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
