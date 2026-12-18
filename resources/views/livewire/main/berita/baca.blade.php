<div>
    <section class="inner-header divider layer-overlay overlay-theme-colored-7"
        data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg">
        <div class="container pt-120 pb-60">
            <!-- Section Content -->
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="text-theme-colored2 font-36">{{ $blog->judul }}</h2>
                        <ol class="breadcrumb text-left mt-10 white">
                            <li><a href="#">Home</a></li>
                            <li><a href="javascript:void(0)">{{ $get->category }}</a></li>
                            <li class="active">{{ $blog->judul }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Blog -->
    <section>
        <div class="container mt-30 mb-30 pt-30 pb-30">
            <div class="row">
                <div class="col-md-9">
                    <div class="blog-posts single-post">
                        <article class="post clearfix mb-0">
                            <div class="entry-header">
                                <div class="post-thumb thumb"> <img src="{{ asset('storage/' . $blog->foto) }}" alt=""
                                        class="img-responsive img-fullwidth"> </div>
                            </div>
                            <div class="entry-content">
                                <div class="entry-meta media no-bg no-border mt-15 pb-20">
                                    <div
                                        class="entry-date media-left text-center flip bg-theme-colored pt-5 pr-15 pb-5 pl-15">
                                        <ul>
                                            <li class="font-16 text-white font-weight-600">
                                                {{ date('d', strtotime($blog->created_at)) }}</li>
                                            <li class="font-12 text-white text-uppercase">
                                                {{ date('M', strtotime($blog->created_at)) }}</li>
                                        </ul>
                                    </div>
                                    <div class="media-body pl-15">
                                        <div class="event-content pull-left flip">
                                            <h3 class="entry-title text-white text-uppercase pt-0 mt-0"><a
                                                    href="javascript:void(0)">{{ $blog->judul }}</a></h3>
                                        </div>
                                    </div>
                                </div>
                                {!! $blog->deskripsi !!}
                            </div>
                        </article>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sidebar sidebar-left mt-sm-30">
                        <div class="widget">
                            <h5 class="widget-title line-bottom">Latest News</h5>
                            <div class="latest-posts">
                                @foreach ($blogs as $item)
                                    <article class="post media-post clearfix pb-0 mb-10">
                                        <a class="post-thumb" href="/infoterbaru/{{ $get->slug }}/{{ $blog->slug }}"><img src="https://placehold.it/75x75"
                                                alt=""></a>
                                        <div class="post-right">
                                            <h5 class="post-title mt-0"><a href="/infoterbaru/{{ $get->slug }}/{{ $item->slug }}">{{ $item->judul }}</a></h5>
                                            {!! \Illuminate\Support\Str::limit($item->deskripsi, 30) !!}
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
