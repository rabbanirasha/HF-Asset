<?php

namespace App\Livewire\Datatables;

use App\Models\CA_tblStockInv;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class CAStockInvTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = CA_tblStockInv::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('Stockid')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('Stockid', 'desc')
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

    // public function filters(): array
    // {
    //     $fund_filter = DB::table('CA_tblReceived as A')->join('Setup_tblFund_List as B','A.FundID','=','B.FundCOAID')->select('B.FundCOAID','B.FundCode')->get();
    //     $fund_filter_array[''] = "All";
    //     foreach ($fund_filter as $item){
    //         $fund_filter_array[$item->FundCOAID] = $item->FundCode;
    //     }

    //     $instr_filter = DB::table('CA_tblReceived as A')->join('Market_tblInstrument_List as B','A.InstrumentID','=','B.InstrumentID')->select('B.InstrumentID','B.instrumentCODE')->get();
    //     $instr_filter_array[''] = "All";
    //     foreach ($instr_filter as $item){
    //         $instr_filter_array[$item->InstrumentID] = $item->instrumentCODE;
    //     }

    //     $catype_filter = DB::table('CA_tblReceived as A')->join('Stock_tblCaType as B','A.CaType','=','B.CaTypeID')->select('B.CaTypeID','B.Description')->get();
    //     $catype_filter_array[''] = "All";
    //     foreach ($catype_filter as $item){
    //         $catype_filter_array[$item->CaTypeID] = $item->Description;
    //     }

    //     return [
    //         SelectFilter::make('Fund')
    //         ->options($fund_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('CA_tblReceived.FundID', $value);
    //         }),

    //         SelectFilter::make('Instrument')
    //         ->options($instr_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('CA_tblReceived.InstrumentID', $value);
    //         }),

    //         SelectFilter::make('Action Status')
    //         ->options($catype_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('CA_tblReceived.CaType', $value);
    //         }),

    //     ];
    // }

    public function columns(): array
    {
        return [
            Column::make('Stockid','Stockid')->sortable()->searchable(),
            Column::make('StockDate','StockDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('MatureDate','MatureDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Instrument','Market_tblInstrument_List.instrumentCODE')->sortable()->searchable(),
            Column::make('CaTypeID','Stock_tblCaType.CaName')->sortable()->searchable(),
            Column::make('Description','Descriptions')->sortable()->searchable(),
            Column::make('Quantity','Quantity')->sortable()->searchable(),
            Column::make('Rate','Rate')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Value','Rate')->format(fn($value, $row, Column $column) => number_format($row['Rate']*$row['Quantity'],2)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->Stockid, 'id_ky'=>'Stockid', 't_name' => $this->table_name]))->html(),
        ];
    }
}
