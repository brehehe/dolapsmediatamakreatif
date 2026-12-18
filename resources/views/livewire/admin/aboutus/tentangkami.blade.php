<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tentang Kami</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Tentang Kami</a></li>
                        <li class="breadcrumb-item active">Tentang Kami</li>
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
                            <h3 class="card-title">Tentang Kami</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form wire:submit.prevent="submit">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Nama</label>
                                    <input type="text" wire:model="text"
                                        class="form-control @error('text') is-invalid @enderror" id="exampleInputEmail1"
                                        placeholder="Nama">
                                    @error('text')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputFile">Foto Input</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true"
                                                x-on:livewire-upload-finish="isUploading = false"
                                                x-on:livewire-upload-error="isUploading = false"
                                                x-on:livewire-upload-progress="progress = $event.detail.progress">
                                                <input wire:model="image" type="file"
                                                    class="custom-file-label @error('image') is-invalid @enderror">
                                                <div x-show="isUploading">
                                                    <progress max="100" x-bind:value="progress"></progress>
                                                </div>
                                            </div>
                                            @error('image')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    @if ($image)
                                        <img src="{{ $image->temporaryUrl() }}" class="img-fluid"
                                            style="height: 400px;object-fit: contain;">
                                    @else
                                        @if (is_numeric($type))
                                            @if (!empty($imagepreview))
                                                <img src="{{ asset('storage/' . $imagepreview) }}"
                                                    class="img-fluid" style="height: 400px;object-fit: contain;">
                                            @elseif (empty($imagepreview))
                                                <img src="{{ asset('assets/admin/images/no-image.png') }}"
                                                    class="img-fluid" style="height: 400px;object-fit: contain;">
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
</div>
