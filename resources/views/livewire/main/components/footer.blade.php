<div>
    <footer id="footer" class="footer" data-bg-color="#212331">
        <div class="container pt-70 pb-40">
            <div class="row">
                <div class="col-sm-6 col-md-4">
                    <div class="widget dark">
                        <img class="mt-5 mb-20" alt="" src="{{ asset('assets/main/images/93dc/download.png') }}"
                            height="100">
                        <p>203, Envato Labs, Behind Alis Steet, Melbourne, Australia.</p>
                        <ul class="list-inline mt-5">
                            <li class="m-0 pl-10 pr-10"> <i class="fa fa-phone text-theme-colored2 mr-5"></i> <a
                                    class="text-gray" href="#">{{ $config->no_telp }}</a> </li>
                            <br>
                            <li class="m-0 pl-10 pr-10"> <i class="fa fa-envelope-o text-theme-colored2 mr-5"></i> <a
                                    class="text-gray" href="#">{{ $config->email }}</a> </li>
                            <li class="m-0 pl-10 pr-10"> <i class="fa fa-globe text-theme-colored2 mr-5"></i> <a
                                    class="text-gray" href="https://{{ $config->domain }}/">{{ $config->domain }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="widget dark">
                        <h4 class="widget-title line-bottom-theme-colored-2">Useful Links</h4>
                        <ul class="angle-double-right list-border">
                            <li><a href="/">Home Page</a></li>
                            <li><a href="/aboutus/tentangkami">Tentang Kami</a></li>
                            <li><a href="/infoterbaru/berita">Berita</a></li>
                            <li><a href="/galeri">Galeri</a></li>
                            <li><a href="/kontak/hubin">Kontak</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="widget dark">
                        <h4 class="widget-title line-bottom-theme-colored-2">Top News</h4>
                        <div class="latest-posts">
                            @foreach ($blog as $item)
                                <article class="post media-post clearfix pb-0 mb-10">
                                    <a class="post-thumb" href="#"><img src="" alt=""></a>
                                    <div class="post-right">
                                        <h5 class="post-title mt-0 mb-5"><a href="#">{{ $item->judul }}</a></h5>
                                        <p class="post-date mb-0 font-12">
                                            {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom" data-bg-color="#2b2d3b">
            <div class="container pt-20 pb-20">
                <div class="row">
                    <div class="col-md-6">
                        <p class="font-12 text-black-777 m-0 sm-text-center">Copyright &copy;{{ now()->year }}
                            ThemeMascot. All
                            Rights
                            Reserved
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>
