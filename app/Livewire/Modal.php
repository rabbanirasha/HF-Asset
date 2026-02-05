<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Modal extends Component
{
    public $rec_id, $id_ky, $table_name,$modal_title, $t_msg;
    public array $row=[];
    public array $special_info=[];
    public $data = [];
    public $columns = [];
    public $columnTypes = [];

    #[on('view-mode')]
    public function view($record_id, $id_key, $table_name){
        $this->mode = 'view';
        $this->rec_id = $record_id;
        $this->table_name = $table_name;
        $this->id_ky = $id_key;
        $raw_row = DB::table($table_name)->where($id_key, $record_id)->get();
        $this->row = json_decode(json_encode($raw_row),true);
        $this->modal_title = "View Details";

        if ($table_name == "Fdr_tblFdrOrder_List"){
            $raw_special_info = DB::table($table_name)->where($id_key, $record_id)
            ->join('Setup_tblBank_List as A', 'Fdr_tblFdrOrder_List.BankID', '=', 'A.BankID')
            ->join('Setup_tblBankBranch_List as B', 'Fdr_tblFdrOrder_List.BankBranchID', '=', 'B.BankBranchID')
            ->join('Fdr_tblExciseDutySlot as C', function($join){
                $join->on('Fdr_tblFdrOrder_List.FDRAmount', '>=', 'C.MinAmount');
                $join->on('Fdr_tblFdrOrder_List.FDRAmount', '<=', 'C.MaxAmount');
            })
            ->select('A.BankName as Bank Name', 'B.BankBranchName as Bank Branch Name', 'B.Address as Bank Branch Address', 'C.Charge as Excise Duty')
            ->get();
            $this->special_info = json_decode(json_encode($raw_special_info),true);    
        }

        if ($table_name == "OpenFund_tblSalesDetails"){
            $raw_special_info = DB::table($table_name)->where($id_key, $record_id)
            ->join('OpenFund_tblSales as A', 'OpenFund_tblSalesDetails.SaleID', '=', 'A.SaleID')
            ->join('OpenFund_tblInvestor_List as B', 'A.RegistrationID', '=', 'B.RegistrationID')
            ->select('B.Name as Name', 'B.NationalID as NID','B.BOAccNo as BOID','B.TIN as TIN', 'B.CellNo as Mobile', 'B.Email as Email')
            ->get();
            $this->special_info = json_decode(json_encode($raw_special_info),true);    
        }

    }

    #[on('edit-mode')]
    public function edit($record_id, $id_key, $table_name){
        $this->rec_id = $record_id;
        $this->table_name = $table_name;
        $this->id_ky = $id_key;
        $this->modal_title = "Edit Details";

        $this->columns = Schema::getColumnListing($table_name);

        foreach ($this->columns as $column) {
            $this->columnTypes[$column] = Schema::getColumnType($table_name, $column);
        }
        
        if ($record_id) { //edit row
            $this->data = (array) DB::table($table_name)->where($id_key, $record_id)->first() ?? [];
        } else { //add new row
            $this->data = array_fill_keys($this->columns, '');
        }

    }

    public function save()
    {
        if (empty($this->id_ky)) {
            $this->id_ky = Schema::getColumnListing($this->table_name)[0] ?? null;
        }
               
        $payload = collect($this->data)
            ->only($this->columns)
            ->except([$this->id_ky, 'created_at', 'updated_at']);

        $now = now();
        $hasCreatedAt = Schema::hasColumn($this->table_name, 'created_at');
        $hasUpdatedAt = Schema::hasColumn($this->table_name, 'updated_at');      

        if ($this->rec_id) {
            // Edit row
            if ($hasUpdatedAt) {
                $payload = $payload->merge(['updated_at' => $now]);
            } 

            DB::table($this->table_name)
                ->where($this->id_ky, $this->rec_id)
                ->update($payload->toArray());

        } else {
            // Add new row
            // Auto-increment logic for custom ID column
            $nextId = DB::table($this->table_name)->max($this->id_ky) + 1;
            $payload = $payload->merge([$this->id_ky => $nextId]);

            if ($hasCreatedAt) {
                $payload = $payload->merge(['created_at' => $now]);
            }                         
            if ($hasUpdatedAt) {
                $payload = $payload->merge(['updated_at' => $now]);
            }                     

            DB::table($this->table_name)->insert($payload->toArray());
        }

        $this->reset(['table_name', 'rec_id', 'columns', 'data', 'id_ky']);
        $this->dispatch('refreshDatatable');
        $this->t_msg = "✅ Data Saved Successfully";
    }

    public function close(){
        $this->reset();
    }

    public function render(){
        return view('livewire.modal');
    }
}
