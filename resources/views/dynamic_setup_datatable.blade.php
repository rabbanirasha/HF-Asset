<x-app-layout>
    <x-slot:title>{{trim(preg_replace('/([A-Z])/', ' $1', substr($URL,9)))}}</x-slot:title>
    <div class="d-flex justify-content-between align-items-center">
        <h3 class="text-dark mb-0"><strong>{{trim(preg_replace('/([A-Z])/', ' $1', substr($URL,9)))}}</strong></h3>
        <div class = "ms-5 d-flex">
            <script> let tableName = ''; window.addEventListener('table-name-ready', (event) => { tableName = event.detail.table_name;}); </script>
            <a class="btn btn-light" role="button" href="{{url('/setup')}}"><i class="fas fa-chevron-left fa-sm text-w-100"></i><strong>&nbsp;BACK TO SETUP</strong></a>
            <button class="btn btn-primary d-inline-block" data-bs-toggle="modal" data-bs-target="#the_modal" onclick="window.dispatchEvent(new CustomEvent('edit-mode', { detail: {record_id:'',id_key:'',table_name:tableName }}))"><i class="fas fa-plus-circle fa-sm text-w-100"></i><strong>&nbsp;ADD</strong></button>
        </div> 
    </div>
    <div class="mb-4"><span class="badge text-bg-warning"></span></div>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col">
                @livewire('datatables.setup-table', ['table' => ['table' => $URL]])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>