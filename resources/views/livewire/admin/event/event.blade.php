<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Event</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item active">Event</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Event</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form wire:submit.prevent="submit">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Judul</label>
                                    <input type="text" wire:model="judul"
                                        class="form-control @error('judul') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="Judul">
                                    @error('judul')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Jam Mulai</label>
                                            <input type="time" class="form-control @error('waktu_mulai') is-invalid @enderror" wire:model="waktu_mulai">
                                            @error('waktu_mulai')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Jam Selesai</label>
                                            <input type="time" class="form-control @error('waktu_selesai') is-invalid @enderror" wire:model="waktu_selesai">
                                            @error('waktu_selesai')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="">Tanggal</label>
                                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" wire:model="tanggal">
                                    @error('tanggal')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Lokasi</label>
                                    <input type="text" wire:model="location"
                                        class="form-control @error('location') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="Lokasi">
                                    @error('location')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Deskripsi</label>
                                    <textarea wire:model="deskripsi" placeholder="Deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"></textarea>
                                    @error('deskripsi')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            @if ($data_id)
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <button type="button" wire:click="clear" class="btn btn-danger">Cancel</button>
                                </div>
                            @else
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            @endif
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <select wire:model="perPage" class="form-control" id="">
                                    <option value="10">10</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="1000">1000</option>
                                </select>
                            </h3>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="search" wire:model="search" class="form-control float-right"
                                        placeholder="Search">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Waktu Mulai</th>
                                        <th>Waktu Selesai</th>
                                        <th>Tanggal</th>
                                        <th>Lokasi</th>
                                        <th>Deskripsi</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($event as $item)
                                        <tr>
                                            <td>{{ $event->currentPage() * $perPage - $perPage + $loop->iteration }}
                                            </td>
                                            <td>{{ $item->judul }}</td>
                                            <td>{{ $item->waktu_mulai }}</td>
                                            <td>{{ $item->waktu_selesai }}</td>
                                            <td>{{ $item->tanggal }}</td>
                                            <td>{{ $item->location }}</td>
                                            <td>{{ $item->deskripsi }}</td>
                                            <td>
                                                <button wire:click='edit({{ $item->id }})'
                                                    class="btn btn-warning btn-sm text-white"
                                                    @if ($item->slug == 'berita') disabled @endif>
                                                    <i class="fa fa-pen"></i>
                                                </button>
                                                <button
                                                    onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                    wire:click="delete({{ $item->id }})"
                                                    class="btn btn-pill btn-sm btn-danger btn-air-danger"
                                                    data-toggle="tooltip" title="Hapus"
                                                    @if ($item->slug == 'berita') disabled @endif>
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-6 d-flex align-item-center">
                                Showing {{ $event->firstItem() }} to {{ $event->lastItem() }} out of
                                {{ $event->total() }}
                                results
                            </div>
                            <div class="col-6 text-end float-end pull-end">
                                {{ $event->links('vendor.livewire.bootstrap') }}
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
</div>
