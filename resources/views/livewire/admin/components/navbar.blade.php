<div>
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="index3.html" class="brand-link">
            <img src="{{ asset('assets/admin') }}/dist/img/AdminLTELogo.png" alt="AdminLTE Logo"
                class="brand-image img-circle elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">AdminLTE 3</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="{{ asset('assets/admin') }}/dist/img/user2-160x160.jpg" class="img-circle elevation-2"
                        alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block">{{ Auth::user()->username }}</a>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                 with font-awesome or any other icon font library -->
                    <li class="nav-item">
                        <a href="/admin" class="nav-link {{ Request::is('admin') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>
                    @if (Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a href="/admin/header/data"
                                class="nav-link {{ Request::is('admin/header/*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user"></i>
                                <p>
                                    Header
                                </p>
                            </a>
                        </li>
                        <li
                            class="nav-item {{ Request::is('admin/aboutus/tentangkami', 'admin/aboutus/profilekepengurusan/*') ? 'menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ Request::is('admin/aboutus/tentangkami', 'admin/aboutus/profilekepengurusan/*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-edit"></i>
                                <p>
                                    Tentang Kami
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/admin/aboutus/tentangkami"
                                        class="nav-link {{ Request::is('admin/aboutus/tentangkami') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Tentang Kami</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/admin/aboutus/profilekepengurusan/data"
                                        class="nav-link {{ Request::is('admin/aboutus/profilekepengurusan/*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Profile Kepengurusan</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="nav-item {{ Request::is('admin/infoterbaru/kategoriberita', 'admin/infoterbaru/berita/*') ? 'menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ Request::is('admin/infoterbaru/kategoriberita', 'admin/infoterbaru/berita/*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-newspaper"></i>
                                <p>
                                    Info Terbaru
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/admin/infoterbaru/kategoriberita"
                                        class="nav-link {{ Request::is('admin/infoterbaru/kategoriberita') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Kategori Berita</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/admin/infoterbaru/berita/data"
                                        class="nav-link {{ Request::is('admin/infoterbaru/berita/*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Berita</p>
                                    </a>
                                </li>
                            </ul>
                        <li
                            class="nav-item {{ Request::is('admin/karir/lowongankerja/*', 'admin/karir/jumlahlulusan') ? 'menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ Request::is('admin/karir/lowongankerja/*', 'admin/karir/jumlahlulusan') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-building"></i>
                                <p>
                                    Karir
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/admin/karir/lowongankerja/data"
                                        class="nav-link {{ Request::is('admin/karir/lowongankerja/*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Lowongan Kerja</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/admin/karir/jumlahlulusan"
                                        class="nav-link {{ Request::is('admin/karir/jumlahlulusan') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Jumlah Lulusan</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="nav-item {{ Request::is('admin/galeri/galeri/*', 'admin/galeri/kategorigaleri') ? 'menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ Request::is('admin/galeri/galeri/*', 'admin/galeri/kategorigaleri') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-image"></i>
                                <p>
                                    Galeri
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/admin/galeri/galeri/data"
                                        class="nav-link {{ Request::is('admin/galeri/galeri/*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Galeri</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/admin/galeri/kategorigaleri"
                                        class="nav-link {{ Request::is('admin/galeri/kategorigaleri') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Kategori Galeri</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="nav-item {{ Request::is('admin/alumni/dataalumni', 'admin/alumni/formalumni') ? 'menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ Request::is('admin/alumni/dataalumni', 'admin/alumni/formalumni') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-university"></i>
                                <p>
                                    Alumni
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="/admin/alumni/dataalumni"
                                        class="nav-link {{ Request::is('admin/alumni/dataalumni') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Data Alumni</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="/admin/alumni/formalumni"
                                        class="nav-link {{ Request::is('admin/alumni/formalumni') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Form Alumni</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/kontak/hubin"
                                class="nav-link {{ Request::is('admin/kontak/hubin') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-phone"></i>
                                <p>
                                    Hubin
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/question"
                                class="nav-link {{ Request::is('admin/question') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clipboard"></i>
                                <p>
                                    Question
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/event" class="nav-link {{ Request::is('admin/event') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar"></i>
                                <p>
                                    Event
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/admin/configuration"
                                class="nav-link {{ Request::is('admin/configuration') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-wrench"></i>
                                <p>
                                    Configuration
                                </p>
                            </a>
                        </li>
                    @elseif(Auth::user()->role == 'siswa')
                        <li class="nav-item">
                            <a href="/admin/siswa/formalumni"
                                class="nav-link {{ Request::is('admin/siswa/formalumni') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user"></i>
                                <p>
                                    Form Alumni
                                </p>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        @livewire('auth.logout')
                    </li>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>
</div>
