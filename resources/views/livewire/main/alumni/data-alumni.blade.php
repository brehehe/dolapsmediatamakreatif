<div>
    @include('livewire.main.alumni.modal')
    <section class="inner-header divider layer-overlay overlay-theme-colored-7"
        data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg">
        <div class="container pt-120 pb-60">
            <!-- Section Content -->
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="text-theme-colored2 font-36">Data Alumni</h2>
                        <ol class="breadcrumb text-left mt-10 white">
                            <li><a href="/home">Home</a></li>
                            <li class="active">Data Alumni</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="team">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-4 mb-3 d-flex">
                            @php
                                $years = range(1900, strftime('%Y', time()));
                            @endphp
                            <select class="form-control" style="height: 40px;" wire:model="tahun_angkatan">
                                <option value="0">Pilih Angkatan</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 d-flex">
                    <input type="search" class="form-control" style="height: 40px;" placeholder="Cari Nama.."
                        wire:model="search">
                </div>
            </div>
            <div class="row mtli-row-clearfix" style="margin-top: 25px">
                @foreach ($alumni as $item)
                    <div class="col-sm-3">
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#view"
                        wire:click="modal({{ $item->id }})">
                            <div class="card">
                                <div class="card-body border-1px-theme-colored">
                                    <img src="{{ asset('storage/' . $item->foto) }}"
                                        class="card-img-top mx-auto border border-light rounded-circle"
                                        alt="Photo profile alumni" loading="lazy"
                                        style="width: 10em; height: 10em; border-radius: 50%">
                                    <h5 class="card-title text-center my-3 judul-halaman">
                                        <a class="stretched-link text-decoration-none text-dark"
                                            href="javascript:void(0)" data-toggle="modal" data-target="#view"
                                            wire:click="modal({{ $item->id }})">{{ $item->nama_lengkap }}</a>
                                    </h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <b>Tahun Lulus</b>
                                            <span class="badge badge-info">{{ $item->tahun_lulus }}</span>
                                        </li>
                                        <li class="list-group-item"><b>Status</b>
                                            <span class="badge badge-primary">
                                                @if ($item->status == 'b')
                                                    Bekerja
                                                @elseif ($item->status == 'k')
                                                    Kuliah
                                                @elseif ($item->status == 'bk')
                                                    Bekerja dan Kuliah
                                                @endif
                                            </span>
                                        </li>
                                    </ul>
                                    <div class="border-5px">
                                        <small class="text-muted">Ditambahkan:
                                            {{ $item->created_at->isoFormat('D MMMM Y') }}</small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <center>
                {{ $alumni->links('vendor.livewire.main') }}
            </center>
        </div>
    </section>
</div>
