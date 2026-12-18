<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Lowongan Kerja</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Karir</a></li>
                        <li class="breadcrumb-item active">Lowongan Kerja</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    @if ($type == 'data')
        <section class="content">
            <div class="container-fluid">

                <div class="row mb-3">
                    <div class="col-sm-11"></div>
                    <div class="col-sm-1">
                        <div class="input-group input-group-sm float-sm-right">
                            <a href="/admin/karir/lowongankerja/tambah" class="btn btn-primary">Tambah</a>
                        </div>
                    </div>
                </div>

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
                                            <th>Deskripsi</th>
                                            <th>Opsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($job as $item)
                                            <tr>
                                                <td>{{ $job->currentPage() * $perPage - $perPage + $loop->iteration }}
                                                </td>
                                                <td>{{ $item->judul }}</td>
                                                <td><span class="tag tag-success">{!! $item->deskripsi !!}</span></td>
                                                <td>
                                                    <a href="/admin/karir/lowongankerja/{{ $item->id }}"
                                                        class="btn btn-warning btn-sm text-white">
                                                        <i class="fa fa-pen"></i>
                                                    </a>
                                                    <button
                                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                        wire:click="delete({{ $item->id }})"
                                                        class="btn btn-pill btn-sm btn-danger btn-air-danger"
                                                        data-toggle="tooltip" title="Hapus">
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
                                    Showing {{ $job->firstItem() }} to {{ $job->lastItem() }} out of
                                    {{ $job->total() }}
                                    results
                                </div>
                                <div class="col-6 text-end float-end pull-end">
                                    {{ $job->links('vendor.livewire.bootstrap') }}
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
    @elseif ($type == 'tambah' || is_numeric($this->type))
        <section class="content">
            <div class="container-fluid">
                <div class="row mb-3">
                    <div class="col-sm-11"></div>
                    <div class="col-sm-1">
                        <div class="input-group input-group-sm float-sm-right">
                            <a href="/admin/karir/lowongankerja/data" class="btn btn-primary">Kembali</a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Lowongan Kerja</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form wire:submit.prevent="submit">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Judul Lowongan Kerja</label>
                                        <input type="text" wire:model="judul"
                                            class="form-control @error('judul') is-invalid @enderror"
                                            id="exampleInputEmail1" placeholder="Judul Lowongan Kerja">
                                        @error('judul')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputFile">Foto Input</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <div x-data="{ isUploading: false, progress: 0 }"
                                                    x-on:livewire-upload-start="isUploading = true"
                                                    x-on:livewire-upload-finish="isUploading = false"
                                                    x-on:livewire-upload-error="isUploading = false"
                                                    x-on:livewire-upload-progress="progress = $event.detail.progress">
                                                    <input wire:model="foto" type="file"
                                                        class="custom-file-label @error('foto') is-invalid @enderror">
                                                    <div x-show="isUploading">
                                                        <progress max="100" x-bind:value="progress"></progress>
                                                    </div>
                                                </div>
                                                @error('foto')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        @if ($foto)
                                            <img src="{{ $foto->temporaryUrl() }}" class="img-fluid"
                                                style="height: 400px;object-fit: contain;">
                                        @else
                                            @if (is_numeric($type))
                                                @if (!empty($fotopreview))
                                                    <img src="{{ asset('storage/' . $fotopreview) }}"
                                                        class="img-fluid"
                                                        style="height: 400px;object-fit: contain;">
                                                @elseif (empty($fotopreview))
                                                    <img src="{{ asset('assets/admin/images/no-image.png') }}"
                                                        class="img-fluid"
                                                        style="height: 400px;object-fit: contain;">
                                                @endif
                                            @endif
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <div wire:ignore>
                                            <label for="">Deskripsi</label>
                                            <textarea id="editor" data-note="@this" wire:model.defer="deskripsi">{{ $deskripsi }}</textarea>
                                        </div>
                                        @error('deskripsi')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" id="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
</div>
