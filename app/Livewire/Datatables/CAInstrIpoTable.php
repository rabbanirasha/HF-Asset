<?php

namespace App\Livewire\Datatables;

use App\Models\CA_tblInstrumentIPOOperations;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class CAInstrIpoTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = CA_tblInstrumentIPOOperations::query();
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

    // public function filters(): array
    // {
    //     $catype_filter = DB::table('CA_tblCaTickets as A')->join('Stock_tblCaType as B','A.CaTypeID','=','B.CaTypeID')->select('B.CaTypeID','B.Description')->get();
    //     $catype_filter_array[''] = "All";
    //     foreach ($catype_filter as $item){
    //         $catype_filter_array[$item->CaTypeID] = $item->Description;
    //     }

    //     $instr_filter = DB::table('CA_tblCaTickets as A')->join('Market_tblInstrument_List as B','A.InstrumentID','=','B.InstrumentID')->select('B.InstrumentID','B.instrumentCODE')->get();
    //     $instr_filter_array[''] = "All";
    //     foreach ($instr_filter as $item){
    //         $instr_filter_array[$item->InstrumentID] = $item->instrumentCODE;
    //     }

    //     $status_filter = DB::table('CA_tblCaTickets as A')->join('CA_tblActionStatus as B','A.ActionStatusID','=','B.ActionStatusID')->select('B.ActionStatusID','B.ActionStatusName')->get();
    //     $status_filter_array[''] = "All";
    //     foreach ($status_filter as $item){
    //         $status_filter_array[$item->ActionStatusID] = $item->ActionStatusName;
    //     }

    //     return [
    //         SelectFilter::make('CA Type')
    //         ->options($catype_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('CA_tblCaTickets.CaTypeID', $value);
    //         }),

    //         SelectFilter::make('Instrument')
    //         ->options($instr_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('CA_tblCaTickets.InstrumentID', $value);
    //         }),

    //         SelectFilter::make('Action Status')
    //         ->options($status_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('CA_tblCaTickets.ActionStatusID', $value);
    //         }),

    //     ];
    // }

    public function columns(): array
    {
        return [
            Column::make('RecordID','RecordID')->sortable()->searchable(),
            Column::make('ApplicationDate','ApplicationDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('ClaimDate','ClaimDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('CollectedDate','CollectedDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('InstrumentID','InstrumentID')->sortable()->searchable(),
            Column::make('CA Ticket','DeclarationRecordID')->sortable()->searchable(),
            Column::make('LotCount','LotCount')->sortable()->searchable(),
            Column::make('Total Claimed Qty','TotalClaimedQuantity')->sortable()->searchable(),
            Column::make('UnitPrice','UnitPrice')->sortable()->searchable(),
            Column::make('Ops Status','CurrentOperationStatusID')->sortable()->searchable(),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RecordID, 'id_ky'=>'RecordID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
