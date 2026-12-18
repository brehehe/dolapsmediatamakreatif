<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Profile Kepengurusan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item active">Profile Kepengurusan</li>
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
                            <a href="/admin/aboutus/profilekepengurusan/tambah" class="btn btn-primary">Tambah</a>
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
                                            <th>Nama Lengkap</th>
                                            <th>Jabatan</th>
                                            <th>Deskripsi</th>
                                            <th>Opsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($member as $item)
                                            <tr>
                                                <td>{{ $member->currentPage() * $perPage - $perPage + $loop->iteration }}
                                                </td>
                                                <td>{{ $item->nama }}</td>
                                                <td>{{ $item->jabatan }}</td>
                                                <td><span class="tag tag-success">{{ $item->deskripsi }}</span></td>
                                                <td>
                                                    <a href="/admin/aboutus/profilekepengurusan/{{ $item->id }}"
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
                                    Showing {{ $member->firstItem() }} to {{ $member->lastItem() }} out of
                                    {{ $member->total() }}
                                    results
                                </div>
                                <div class="col-6 text-end float-end pull-end">
                                    {{ $member->links('vendor.livewire.bootstrap') }}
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
                            <a href="/admin/aboutus/profilekepengurusan/data" class="btn btn-primary">Kembali</a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Profile Kepengurusan</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form wire:submit.prevent="submit">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Nama</label>
                                        <input type="text" wire:model="nama"
                                            class="form-control @error('nama') is-invalid @enderror"
                                            id="exampleInputEmail1" placeholder="Nama">
                                        @error('nama')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Jabatan</label>
                                        <input type="text" wire:model="jabatan"
                                            class="form-control @error('jabatan') is-invalid @enderror"
                                            id="exampleInputEmail1" placeholder="Jabatan">
                                        @error('jabatan')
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
                                            </div>
                                            @error('foto')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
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
                                        <label for="Deskripsi">Deskripsi</label>
                                        <textarea class="form-control" wire:model.defer="deskripsi" placeholder="Deskripsi">{{ $deskripsi }}</textarea>
                                        @error('deskripsi')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        @section('scripts')
            <script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
            <script>
                ClassicEditor
                    .create(document.querySelector('#editor'))
                    .then(editor => {
                        document.querySelector('#submit').addEventListener('click', () => {
                            let note = $('#editor').data('note');
                            eval(note).set('deskripsi', editor.getData());
                        });
                    })
                    .catch(error => {
                        console.error(error);
                    });
            </script>
        @endsection
    @endif
</div>
