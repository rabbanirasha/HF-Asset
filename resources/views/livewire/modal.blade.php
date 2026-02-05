<!-- Modal -->
<div wire:ignore.self class="modal animate__animated animate__zoomIn" id="the_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fw-bolder text-black fs-5" id="exampleModalLabel">{{$modal_title}}</h1>
        <button wire:click="close" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div wire:loading class="spinner-border text-warning mx-auto my-5" role="status"><span class="visually-hidden">Loading...</span></div>
      @if ($modal_title == 'View Details')
      <div class="modal-body">
        <div class="row">
          @foreach($row as $item)
            @foreach($item as $key=>$value)
            <div class="col-12 col-sm-6 col-lg-3">
              <p class="fw-bold text-primary mb-0">{{$key}} </p>
              <p class="text-black">{{$value}} </p>
            </div>
            @endforeach
          @endforeach
          <hr>
          @foreach($special_info as $item)
            @foreach($item as $key=>$value)
            <div class="col-12 col-sm-6 col-lg-3">
              <p class="fw-bold text-primary mb-0">{{$key}} </p>
              <p class="text-black">{{$value}} </p>
            </div>
            @endforeach
          @endforeach
        </div>
      </div>
      <div class="modal-footer border-0">
        <button wire:click="close" type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      @endif
      @if ($modal_title == 'Edit Details')
      
      <div class="modal-body text-black">
        @foreach ($columns as $column)
        @if (!in_array($column, [$id_ky, 'created_at', 'updated_at']))
          <div class="row mb-3">
            <label class="col-sm-4 col-form-label col-form-label-sm mb-1">{{ Str::title(str_replace('_', ' ', $column)) }}</label>
            @php $type = $columnTypes[$column]; @endphp
            <div class="col-sm-8">
            @if ($type === 'text' || Str::contains($column, 'description'))
              <textarea class="form-control form-control-sm" wire:model.defer="data.{{ $column }}" class="border px-2 py-1 w-full"></textarea>
            @elseif ($type === 'boolean')
              <input class="form-control form-control-sm" type="checkbox" wire:model.defer="data.{{ $column }}">
            @elseif ($type === 'date')
              <input class="form-control form-control-sm" type="date" wire:model.defer="data.{{ $column }}" class="border px-2 py-1 w-full">
            @elseif ($type === 'datetime')
              <input class="form-control form-control-sm" type="datetime-local" wire:model.defer="data.{{ $column }}" class="border px-2 py-1 w-full">
            @elseif ($type === 'integer' || $type === 'decimal' || $type === 'float')
              <input class="form-control form-control-sm" type="number" wire:model.defer="data.{{ $column }}" class="border px-2 py-1 w-full">
            @else
              <input class="form-control form-control-sm" type="text" wire:model.defer="data.{{ $column }}" class="border px-2 py-1 w-full">
            @endif
            </div>
          </div>
        @endif
        @endforeach
        <div class="text-center" id="formSavedToast"> {{$t_msg}}</div>
      </div>
      <div class="modal-footer border-0">
        <button wire:click="close" type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button wire:click="save" class="btn btn-primary {{ $t_msg ? 'd-none' : ''}}">Save</button>
      </div>
      @endif
    </div>
  </div>
</div>