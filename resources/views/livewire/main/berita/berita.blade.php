<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    <section class="inner-header divider layer-overlay overlay-theme-colored-7"
        data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg">
        <div class="container pt-120 pb-60">
            <!-- Section Content -->
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="text-theme-colored2 font-36">{{ $get->category }}</h2>
                        <ol class="breadcrumb text-left mt-10 white">
                            <li><a href="/home">Home</a></li>
                            <li><a href="javascript:void(0)">Pages</a></li>
                            <li class="active">{{ $get->category }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Events Grid -->
    <section>
        <div class="container pt-70 pb-40">
            <div class="section-content">
                <div class="row multi-row-clearfix">
                    @forelse ($blog as $item)
                        <div class="col-sm-6 col-md-4">
                            <article class="post clearfix mb-30">
                                <div class="entry-header">
                                    <div class="post-thumb thumb">
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt=""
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
                                                    <a href="blog-single-left-sidebar.html">{{ $item->judul }}</a>
                                                </h4>
                                                <ul class="list-inline">
                                                    <li><i class="fa fa-user-o mr-5 text-theme-colored2"></i>By Author
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mt-5">{!! \Illuminate\Support\Str::limit($item->deskripsi, 47) !!}</p>
                                    <a class="btn btn-default btn-flat font-12 mt-10 ml-5"
                                        href="/infoterbaru/{{ $get->slug }}/{{ $item->slug }}"> View
                                        Details</a>
                                </div>
                            </article>
                        </div>
                    @empty
                        <center>
                            <h2>
                                Berita Masih Kosong
                            </h2>
                        </center>
                    @endforelse
                </div>
                <center>
                    {{ $blog->links('vendor.livewire.main') }}
                </center>
            </div>
        </div>
    </section>
</div>
