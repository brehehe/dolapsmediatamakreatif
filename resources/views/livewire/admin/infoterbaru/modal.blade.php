<div>
    <div wire:ignore.self class="modal fade" id="modal-default">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ $judul }} - deskripsi</h4>
                    <button type="button" class="close" data-dismiss="modal" wire:click="clear"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{!! $deskripsi !!}}
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" wire:click="clear" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="foto">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ $judul }} - foto</h4>
                    <button type="button" class="close" data-dismiss="modal" wire:click="clear"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('storage/'.$fotopreview) }}" class="img-fluid" style="height: 500px" alt="{{ asset('storage/'.$fotopreview) }}">
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" wire:click="clear" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
