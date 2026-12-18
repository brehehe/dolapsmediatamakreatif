<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Configuration</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item active">Configuration</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Configuration</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form wire:submit.prevent="submit">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">No Telepon</label>
                                    <input type="text" wire:model="no_telp"
                                        class="form-control @error('no_telp') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="No Telepon">
                                    @error('no_telp')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Email</label>
                                    <input type="email" wire:model="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="Email">
                                    @error('email')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Domain</label>
                                    <input type="text" wire:model="domain"
                                        class="form-control @error('domain') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="Domain">
                                    @error('domain')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Alamat</label>
                                    <input type="text" wire:model="alamat"
                                        class="form-control @error('alamat') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="Alamat">
                                    @error('alamat')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputFile">Foto Header</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                                x-on:livewire-upload-finish="isUploading = false"
                                                x-on:livewire-upload-error="isUploading = false"
                                                x-on:livewire-upload-progress="progress = $event.detail.progress">
                                                <input wire:model="foto_header" type="file"
                                                    class="custom-file-label @error('foto_header') is-invalid @enderror">
                                                <div x-show="isUploading">
                                                    <progress max="100" x-bind:value="progress"></progress>
                                                </div>
                                            </div>
                                        </div>
                                        @error('foto_header')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    @if ($foto_header)
                                        <img src="{{ $foto_header->temporaryUrl() }}" class="img-fluid"
                                            style="height: 400px;object-fit: contain;">
                                    @else
                                        @if (!empty($foto_headerpreview))
                                            <img src="{{ asset('storage/' . $foto_headerpreview) }}"
                                                class="img-fluid" style="height: 400px;object-fit: contain;">
                                        @endif
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputFile">Foto Footer</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                                x-on:livewire-upload-finish="isUploading = false"
                                                x-on:livewire-upload-error="isUploading = false"
                                                x-on:livewire-upload-progress="progress = $event.detail.progress">
                                                <input wire:model="foto_footer" type="file"
                                                    class="custom-file-label @error('foto_footer') is-invalid @enderror">
                                                <div x-show="isUploading">
                                                    <progress max="100" x-bind:value="progress"></progress>
                                                </div>
                                            </div>
                                        </div>
                                        @error('foto_footer')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    @if ($foto_footer)
                                        <img src="{{ $foto_footer->temporaryUrl() }}" class="img-fluid"
                                            style="height: 400px;object-fit: contain;">
                                    @else
                                        @if (!empty($foto_footerpreview))
                                            <img src="{{ asset('storage/' . $foto_footerpreview) }}"
                                                class="img-fluid" style="height: 400px;object-fit: contain;">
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
</div>
