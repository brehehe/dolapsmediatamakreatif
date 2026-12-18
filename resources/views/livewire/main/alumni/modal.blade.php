<div>
    <div wire:ignore.self class="modal fade" id="view" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">Detail Alumni</h4>
                </div>
                <div class="modal-body">
                    <center>
                        {{ $modal->nama_lengkap ?? '-' }}
                        @if (!empty($modal->foto))
                            <div style="margin-top: 10px;">
                                <img src="{{ asset('storage/' . $modal->foto) }}"
                                    class="card-img-top mx-auto border border-light rounded-circle"
                                    alt="Photo profile alumni" loading="lazy"
                                    style="width: 10em; height: 10em; border-radius: 50%">
                            </div>
                        @else
                        @endif
                        <div class="row" style="margin-top: 10px">
                            <div class="col-md-6">
                                Tahun Lulus :
                            </div>
                            <div class="col-md-6">Status : </div>
                            <div class="col-md-6">{{ $modal->tahun_lulus ?? '-' }}</div>
                            <div class="col-md-6">
                                @if (!empty($modal->status))
                                    @if ($modal->status == 'b')
                                        Bekerja
                                    @elseif ($modal->status == 'k')
                                        Kuliah
                                    @elseif ($modal->status == 'bk')
                                        Bekerja dan Kuliah
                                    @endif
                                @endif
                            </div>
                        </div>
                    </center>
                    @if (!empty($modal->totalkerja))
                        @if ($modal->totalkerja == 1)
                            <hr>
                            <h4>Kerja</h4>
                            <div class="row" style="margin-top: 10px">
                                <div class="col-md-6">
                                    Nama Perusahaan :
                                </div>
                                <div class="col-md-6">Posisi Perusahaan : </div>
                                <div class="col-md-6">
                                    {{ $modal->nama_perusahaan ?? '-' }}
                                </div>
                                <div class="col-md-6">
                                    {{ $modal->posisi_perusahaan ?? '-' }}
                                </div>
                            </div>
                        @endif
                    @endif
                    @if (!empty($modal->totalkuliah))
                        @if ($modal->totalkuliah == 1)
                            <hr>
                            <h4>Kuliah</h4>
                            <div class="row" style="margin-top: 10px">
                                <div class="col-md-4">
                                    Kuliah :
                                </div>
                                <div class="col-md-4">Jurusan : </div>
                                <div class="col-md-4">Jenjang : </div>
                                <div class="col-md-4">
                                    {{ $modal->nama_kampus ?? '-' }}
                                </div>
                                <div class="col-md-4">
                                    {{ $modal->jurusan_kampus ?? '-' }}
                                </div>
                                <div class="col-md-4">
                                    {{ $modal->jenjang ?? '-' }}
                                </div>
                            </div>
                        @endif
                    @endif
                    @if (!empty($modal->totalberwirausaha))
                        @if ($modal->totalberwirausaha == 1)
                            <hr>
                            <h4>Wirausaha</h4>
                            <div class="row" style="margin-top: 10px">
                                <div class="col-md-12">
                                    Nama Usaha :
                                </div>
                                <div class="col-md-12">
                                    {{ $modal->nama_usaha ?? '-' }}
                                </div>
                            </div>
                        @endif
                    @endif
                    <hr>
                    <h5>
                        Skills :
                    </h5>
                    <p>{{ $modal->skill ?? '-' }}</p>
                    <h5>
                        Portfolio :
                    </h5>
                    <p>{!! $modal->portfolio ?? '-' !!}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
