<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Form Alumni</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item active">Form Alumni</li>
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
                            <h3 class="card-title">Form Alumni</h3>
                        </div>
                        <form wire:submit.prevent='submit'>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label>Nama Lengkap *</label>
                                        <input type="text" wire:model="nama_lengkap"
                                            class="form-control @error('nama_lengkap') is-invalid @enderror">
                                        @error('nama_lengkap')
                                            <span class="invalid-feedback d-block"
                                                style="color: red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="exampleInputFile">Foto Input *</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <div x-data="{ isUploading: false, progress: 0 }"
                                                    x-on:livewire-upload-start="isUploading = true"
                                                    x-on:livewire-upload-finish="isUploading = false"
                                                    x-on:livewire-upload-error="isUploading = false"
                                                    x-on:livewire-upload-progress="progress = $event.detail.progress">
                                                    <input wire:model="foto" type="file"
                                                        class="form-control @error('foto') is-invalid @enderror">
                                                    <div x-show="isUploading">
                                                        <progress max="100" x-bind:value="progress"></progress>
                                                    </div>
                                                </div>
                                            </div>
                                            @error('foto')
                                                <span class="invalid-feedback d-block"
                                                    style="color:red;">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        @if ($foto)
                                            <img src="{{ $foto->temporaryUrl() }}" class="img-fluid"
                                                style="height: 400px;object-fit: contain;">
                                        @else
                                            @if ($fotopreview)
                                                <img src="{{ asset('storage/' . $fotopreview) }}" class="img-fluid"
                                                    style="height: 400px;object-fit: contain;">
                                            @endif
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Alamat Rumah *</label>
                                        <input type="text" wire:model="alamat_rumah"
                                            class="form-control @error('alamat_rumah') is-invalid @enderror">
                                        @error('alamat_rumah')
                                            <span class="invalid-feedback d-block"
                                                style="color: red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Tahun Lulus *</label>
                                        @php
                                            $years = range(1900, strftime('%Y', time()));
                                        @endphp
                                        <select class="form-control @error('tahun_lulus') is-invalid @enderror"
                                            style="height: 40px;" wire:model="tahun_lulus">
                                            <option value=" ">Pilih Tahun Lulus</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endforeach
                                        </select>
                                        @error('tahun_lulus')
                                            <span class="invalid-feedback d-block"
                                                style="color: red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label>Status *</label>
                                        <select wire:model="status"
                                            class="form-control @error('status') is-invalid @enderror">
                                            <option value=" ">Pilih Status</option>
                                            <option value="b">Bekerja</option>
                                            <option value="k">Kuliah</option>
                                            <option value="bk">Bekerja & Kuliah</option>
                                        </select>
                                        @error('status')
                                            <span class="invalid-feedback d-block"
                                                style="color: red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="heading-line-bottom">
                                    <h4 class="heading-title">Bekerja</h4>
                                    <h5 class="heading-title">Isi Bagian Ini Jika Bekerja</h5>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Nama Perusahaan</label>
                                        <input type="text" wire:model="nama_perusahaan" class="form-control">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Jabatan Perusahaan</label>
                                        <input type="text" wire:model="posisi_perusahaan" class="form-control">
                                    </div>
                                </div>
                                <div class="heading-line-bottom">
                                    <h4 class="heading-title">Kuliah</h4>
                                    <h5 class="heading-title">Isi Bagian Ini Jika Kuliah</h5>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label>Nama Kampus</label>
                                        <input type="text" wire:model="nama_kampus" class="form-control">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Jurusan Kampus</label>
                                        <input type="text" wire:model="jurusan_kampus" class="form-control">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>jenjang</label>
                                        <select wire:model="jenjang" class="form-control">
                                            <option value=" ">Pilih Jenjang</option>
                                            <option value="d1">D1</option>
                                            <option value="d2">D2</option>
                                            <option value="d3">D3</option>
                                            <option value="s1">S1</option>
                                            <option value="s2">S2</option>
                                            <option value="s3">S3</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="heading-line-bottom">
                                    <h4 class="heading-title">Berwirausaha</h4>
                                    <h5 class="heading-title">Isi Bagian Ini Jika Berwirausaha</h5>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label>Nama Usaha</label>
                                        <input type="text" wire:model="nama_usaha" class="form-control">
                                    </div>
                                </div>
                                <div class="heading-line-bottom">
                                    <h4 class="heading-title">Skills</h4>
                                    <h5 class="heading-title">Silahkan Deskripsikan Skill Kamu</h5>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label>Skill</label>
                                        <textarea name="skill" class="form-control" rows="5"></textarea>
                                    </div>
                                </div>
                                <div class="heading-line-bottom">
                                    <h4 class="heading-title">Portfolio</h4>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <div wire:ignore>
                                            <label for="">Portfolio</label>
                                            <textarea id="editor" data-note="@this" wire:model.defer="deskripsi">{{ $deskripsi }}</textarea>
                                        </div>
                                        @error('deskripsi')
                                            <span class="invalid-feedback d-block"
                                                style="color: red;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" id="submit" class="btn btn-default">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
