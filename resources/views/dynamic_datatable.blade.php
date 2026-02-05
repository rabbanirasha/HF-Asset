<x-app-layout>
    <x-slot:title>{{$title}}</x-slot:title>
    <div class="d-flex justify-content-between align-items-center">
        <script> let tableName = ''; window.addEventListener('table-name-ready', (event) => { tableName = event.detail.table_name;}); </script>
        <h3 class="text-dark mb-0"><strong>{{$title}}</strong></h3>
        <div class="ms-5">
            @if($componentt == 'investors-table') <a class="btn btn-primary d-inline-block" role="button" href="{{ route('investor_cert')}}"><i class="fas fa-download fa-sm text-w-100"></i><strong>&nbsp;INVESTOR CERTIFICATE</strong></a> @endif
            @if($componentt == 'priceticker-table') <a class="btn btn-primary d-inline-block" role="button" href="#"><i class="fas fa-upload fa-sm text-w-100"></i><strong>&nbsp;TICKER</strong></a> @endif
            <button class="btn btn-primary d-inline-block" data-bs-toggle="modal" data-bs-target="#the_modal" onclick="window.dispatchEvent(new CustomEvent('edit-mode', { detail: {record_id:'',id_key:'',table_name:tableName }}))"><i class="fas fa-plus-circle fa-sm text-w-100"></i><strong>&nbsp;ADD</strong></button>
        </div>
    </div>
    <div class="mb-4"><span class="badge text-bg-warning">{{$isHF==1 ? 'HF Own Portfolio':''}}</span></div>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col">
                @livewire('datatables.'.$componentt)
                </div>
            </div>
        </div>
    </div>
</x-app-layout>