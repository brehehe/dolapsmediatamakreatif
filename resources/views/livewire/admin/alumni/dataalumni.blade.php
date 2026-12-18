<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Alumni</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">alumni</a></li>
                        <li class="breadcrumb-item active">Data Alumni</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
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
                                        <th>Nama Lengkap</th>
                                        <th>Alamat Rumah</th>
                                        <th>Tahun Lulus</th>
                                        <th>Status</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alumni as $item)
                                        <tr>
                                            <td>{{ $alumni->currentPage() * $perPage - $perPage + $loop->iteration }}
                                            </td>
                                            <td>{{ $item->nama_lengkap }}</td>
                                            <td>{{ $item->alamat_rumah }}</td>
                                            <td>{{ $item->tahun_lulus }}</td>
                                            <td>
                                                @if ($item->status == 'b')
                                                    Bekerja
                                                @elseif ($item->status == 'k')
                                                    Kuliah
                                                @elseif ($item->status == 'bk')
                                                    Bekerja dan Kuliah
                                                @endif
                                            </td>
                                            <td>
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
                                Showing {{ $alumni->firstItem() }} to {{ $alumni->lastItem() }} out of
                                {{ $alumni->total() }}
                                results
                            </div>
                            <div class="col-6 text-end float-end pull-end">
                                {{ $alumni->links('vendor.livewire.bootstrap') }}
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
