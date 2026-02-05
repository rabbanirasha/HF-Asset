<?php

namespace App\Livewire\Datatables;

use App\Models\Acc_tblVoucher_List;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class VoucherTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = Acc_tblVoucher_List::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('RecordID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('RecordID', 'desc')
        ->setFiltersVisibilityEnabled()
        ;
    }

    public function bulkActions(): array
    {
        return [
            'exportSelected' => 'Export',
        ];
    }
    public function exportSelected()
    {
        foreach($this->getSelected() as $item){
            // to grab and act on the IDs of the rows that were selected
        }
        // your export code here
        $this->clearSelected();
    }

    public function filters(): array
    {
        $type_filter = DB::table('Acc_tblVoucher_List as A')->join('Acc_tblVoucherType as B','A.VoucherTypeID','=','B.VoucherTypeID')->select('B.VoucherTypeID','B.VoucherTypeName')->get();
        $type_filter_array[''] = "All";
        foreach ($type_filter as $item){
            $type_filter_array[$item->VoucherTypeID] = $item->VoucherTypeName;
        }

        $transact_filter_array[''] = "All";
        $transact_filter_array['0'] = "Debit";
        $transact_filter_array['1'] = "Credit";

        $atype_filter = DB::table('Acc_tblVoucher_List as A')->join('Acc_tblCOA as B','A.COAID','=','B.COAID')->join('Acc_tblAccType as C','B.AccTypeID','=','C.AccTypeID')->select('C.AccTypeID','C.AccTypeName')->distinct()->get();
        $atype_filter_array[''] = "All";
        foreach ($atype_filter as $item){
            $atype_filter_array[$item->AccTypeID] = $item->AccTypeName;
        }

        return [
            SelectFilter::make('Voucher Type')
            ->options($type_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('VoucherTypeID', $value);
            }),

            SelectFilter::make('Transact Type')
            ->options($transact_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('DrCr', $value);
            }),

            SelectFilter::make('Account Type')
            ->options($atype_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('Acc_tblCOA.AccTypeID', $value);
            }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make('Rec. ID','RecordID')->sortable()->searchable(),
            Column::make('Trn. Date','TranDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Voucher. No.','VoucherNo')->sortable()->searchable(),
            Column::make('VType','VoucherTypeID')->sortable()->searchable(),
            Column::make('AccType','Acc_tblCOA.Acc_tblAccType.AccTypeName')->sortable()->searchable(),
            Column::make('COA Name','Acc_tblCOA.COAName')->sortable()->searchable(),
            Column::make('Remarks','Remarks')->sortable()->searchable()->format(fn($value, $row, Column $column) => substr($value,0,30)),
            Column::make('Amount','Amount')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            IconColumn::make('Dr/Cr','DrCr')
            ->setIcon(function ($row, $value) {
                if($value == 1) {
                    return "heroicon-o-plus-circle";
                }
                else{
                    return "heroicon-o-minus-circle";
                }
            })
            ->attributes(function ($row, $value) {
                if($value == 1) {
                    return [
                        'style' => 'width:1.5em',
                        'class' => 'text-success'
                    ];
                }
                else
                {
                    return [
                        'style' => 'width:1.5em',
                        'class' => 'text-danger'
                    ];
                }
            }),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RecordID, 'id_ky'=>'RecordID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
