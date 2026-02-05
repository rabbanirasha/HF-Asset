<x-app-layout>
    <x-slot:title>Setup</x-slot:title>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0"><strong>Setup</strong></h3>
        <!-- <a class="btn btn-primary d-inline-block" role="button" href="#"><i class="fas fa-plus-circle fa-sm text-w-100"></i><strong>&nbsp;ADD</strong></a> -->
    </div>
    <div class="container p-2">
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 row-cols-lg-6 gy-4">
            @foreach($setup_menus as $item)
            <div class="col p-0">
                <a class="text-decoration-none" href="{{url('/setup/'.$item->table_name)}}">
                    <div class="text-center">
                        <i class="far fa-user fs-5 bg-white border-dark-subtle border rounded-circle p-3 mb-2"></i>
                        <p style="font-size:12px;" class="fw-bolder text-dark text-break">{{trim(preg_replace('/([A-Z])/', ' $1', substr($item->table_name,9)))}}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>

</x-app-layout>