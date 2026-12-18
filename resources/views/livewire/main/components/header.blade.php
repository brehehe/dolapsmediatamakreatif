<div>
    <header id="header" class="header">
        <div class="header-middle p-0 bg-lightest xs-text-center">
            <div class="container pt-20 pb-20">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-4">
                        <a class="menuzord-brand pull-left flip sm-pull-center mb-15" href="index-mp-layout1.html"><img
                                src="{{ asset('storage/' . $config->foto_header) }}" width="150" height="150"
                                alt=""></a>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-8">
                        <div class="row">
                            <div class="col-xs-12 col-sm-4 col-md-4">
                                <div class="widget no-border sm-text-center mt-10 mb-10 m-0">
                                    <i
                                        class="pe-7s-headphones text-theme-colored2 font-48 mt-0 mr-15 mr-sm-0 sm-display-block pull-left flip sm-pull-none"></i>
                                    <a href="#" class="font-12 text-gray text-uppercase">Call us for more details</a>
                                    <h5 class="font-13 text-black m-0"> +(62) {{ $config->no_telp }}</h5>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4 col-md-4">
                                <div class="widget no-border sm-text-center mt-10 mb-10 m-0">
                                    <i
                                        class="pe-7s-mail-open text-theme-colored2 font-48 mt-0 mr-15 mr-sm-0 sm-display-block pull-left flip sm-pull-none"></i>
                                    <a href="#" class="font-12 text-gray text-uppercase">Call us for more details</a>
                                    <h5 class="font-13 text-black m-0"> {{ $config->email }}</h5>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4 col-md-4">
                                <div class="widget no-border sm-text-center mt-10 mb-10 m-0">
                                    <i
                                        class="pe-7s-map-marker text-theme-colored2 font-48 mt-0 mr-15 mr-sm-0 sm-display-block pull-left flip sm-pull-none"></i>
                                    <a href="#" class="font-12 text-gray text-uppercase">Company Location</a>
                                    <h5 class="font-13 text-black m-0"> {{ $config->alamat }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-nav">
            <div class="header-nav-wrapper navbar-scrolltofixed bg-white">
                <div class="container">
                    <nav id="menuzord" class="menuzord default menuzord-responsive">
                        <ul class="menuzord-menu">
                            <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="/">Home</a></li>
                            <li
                                class="{{ Request::is('aboutus/tentangkami', 'aboutus/profilekepengurusan') ? 'active' : '' }}">
                                <a href="javascript:void(0)">Tentang Kami</a>
                                <ul class="dropdown">
                                    <li><a href="/aboutus/tentangkami">Tentang Kami</a></li>
                                    <li><a href="/aboutus/profilekepengurusan">Profile Kepengurusan</a></li>
                                </ul>
                            </li>
                            <li class="{{ Request::is('infoterbaru/*') ? 'active' : '' }}">
                                <a href="javascript:void(0)">Info Terbaru</a>
                                <ul class="dropdown">
                                    @foreach ($categoryblog as $item)
                                        <li><a href="/infoterbaru/{{ $item->slug }}">{{ $item->category }}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                            <li
                                class="{{ Request::is('karir/lowongankerja', 'karir/jumlahlulusan') ? 'active' : '' }}">
                                <a href="javascript:void(0)">Karir</a>
                                <ul class="dropdown">
                                    <li><a href="/karir/lowongankerja">Lowongan Kerja</a></li>
                                    <li><a href="/karir/jumlahlulusan">Jumlah Lulusan</a></li>
                                </ul>
                            </li>
                            <li class="{{ Request::is('galeri') ? 'active' : '' }}"><a href="/galeri">Galeri</a></li>
                            <li
                                class="{{ Request::is('alumni/dataalumni', 'alumni/statistikalumni', 'alumni/formalumni') ? 'active' : '' }}">
                                <a href="javascript:void(0)">Data Alumni</a>
                                <ul class="dropdown">
                                    <li><a href="/alumni/dataalumni">Data Alumni</a></li>
                                    <li><a href="/alumni/statistikalumni">Statistik Data Alumni</a></li>
                                    <li><a href="/alumni/formalumni">Form Alumni</a></li>
                                </ul>
                            </li>
                            <li class="{{ Request::is('kontak/hubin', 'kontak/formalumni') ? 'active' : '' }}">
                                <a href="javascript:void(0)">Kontak</a>
                                <ul class="dropdown">
                                    <li><a href="/kontak/hubin">Hubin</a></li>
                                    <li><a href="/kontak/formalumni">Form Alumni</a></li>
                                </ul>
                            </li>
                        </ul>
                        <div class="pull-right sm-pull-none mb-sm-15">
                            <a class="btn btn-colored btn-theme-colored2 mt-15 mt-sm-10 pt-10 pb-10"
                                href="/login">Login</a>
                            <a class="btn btn-colored btn-theme-colored2 mt-15 mt-sm-10 pt-10 pb-10"
                                href="/register">Register</a>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
</div>
