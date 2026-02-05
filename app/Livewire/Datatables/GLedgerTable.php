<?php

namespace App\Livewire\Datatables;

use App\Models\vw_fundLedger;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class GLedgerTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = vw_fundLedger::query();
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
        $fund_filter = DB::table('vw_fundLedger')->select('FundCode')->distinct()->get();
        $fund_filter_array[''] = "All";
        foreach ($fund_filter as $item){
            $fund_filter_array[$item->FundCode] = $item->FundCode;
        }

        $acctype_filter = DB::table('vw_fundLedger')->select('AccTypeName')->distinct()->get();
        $acctype_filter_array[''] = "All";
        foreach ($acctype_filter as $item){
            $acctype_filter_array[$item->AccTypeName] = $item->AccTypeName;
        }

        $type_filter = DB::table('vw_fundLedger as A')->join('Acc_tblVoucherType as B','A.VoucherTypeID','=','B.VoucherTypeID')->select('B.VoucherTypeID','B.VoucherTypeName')->distinct()->get();
        $type_filter_array[''] = "All";
        foreach ($type_filter as $item){
            $type_filter_array[$item->VoucherTypeID] = $item->VoucherTypeName;
        }

        return [
            SelectFilter::make('Fund')
            ->options($fund_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('FundCode', $value);
            }),

            SelectFilter::make('Account Type')
            ->options($acctype_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('AccTypeName', $value);
            }),

            SelectFilter::make('Voucher Type')
            ->options($type_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('VoucherTypeID', $value);
            }),

        ];
    }

    public function columns(): array
    {
        return [
            Column::make('Rec. ID','RecordID')->sortable()->searchable(),
            Column::make('Trn. Date','TranDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('FundCode','FundCode')->sortable()->searchable(),
            Column::make('AccType','AccTypeName')->sortable()->searchable(),
            Column::make('VType','VoucherTypeID')->sortable()->searchable(),
            Column::make('Voucher No.','VoucherNo')->sortable()->searchable(),
            Column::make('COAName','COAName')->sortable()->searchable(),
            Column::make('Debit','Debit')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Credit','Credit')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RecordID, 'id_ky'=>'RecordID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
