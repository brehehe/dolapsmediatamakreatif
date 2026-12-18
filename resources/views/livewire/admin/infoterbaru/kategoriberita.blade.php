<div>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Kategori Berita</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Info Terbaru</a></li>
                        <li class="breadcrumb-item active">Kategori Berita</li>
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
                            <h3 class="card-title">Kategori Berita</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form wire:submit.prevent="submit">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Kategori Berita</label>
                                    <input type="text" wire:model="category"
                                        class="form-control @error('category') is-invalid @enderror"
                                        id="exampleInputEmail1" placeholder="Kategori Berita">
                                    @error('category')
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
                                        <th>Kategori Berita</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($category_blog as $item)
                                        <tr>
                                            <td>{{ $category_blog->currentPage() * $perPage - $perPage + $loop->iteration }}
                                            </td>
                                            <td>{{ $item->category }}</td>
                                            <td>
                                                <button wire:click='edit({{ $item->id }})'
                                                    class="btn btn-warning btn-sm text-white" @if ($item->slug == 'berita') disabled @endif>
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
                                Showing {{ $category_blog->firstItem() }} to {{ $category_blog->lastItem() }} out of
                                {{ $category_blog->total() }}
                                results
                            </div>
                            <div class="col-6 text-end float-end pull-end">
                                {{ $category_blog->links('vendor.livewire.bootstrap') }}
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
