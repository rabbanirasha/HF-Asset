<div class="d-flex d-inline-block">
    <button class="btn btn-primary btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#the_modal" @click="$dispatch('view-mode',{record_id:'{{$rec_id}}',id_key:'{{$id_ky}}',table_name:'{{$t_name}}' })"><i class="fas fa-info-circle fa-sm text-white"></i>&nbsp;View</a>
    <button class="btn btn-secondary btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#the_modal" @click="$dispatch('edit-mode',{record_id:'{{$rec_id}}',id_key:'{{$id_ky}}',table_name:'{{$t_name}}' })"><i class="fas fa-edit fa-sm text-white"></i>&nbsp;Edit</a>
</div>