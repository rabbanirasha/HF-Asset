<?php

namespace App\Livewire\Datatables;

use App\Models\CA_tblIPO_RPO_Placement;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class CAIpoRpoPlaceTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = CA_tblIPO_RPO_Placement::query();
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
            Column::make('S Open','SubscriptionOpenDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('S Close','SubscriptionCloseDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('PaidDate','PaidDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('LotteryDate','LotteryDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('EffectiveDate','EffectiveDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Instrument','Market_tblInstrument_List.instrumentCODE')->sortable()->searchable(),
            Column::make('Fund','Setup_tblFund_List.FundCode')->sortable()->searchable(),
            Column::make('FaceValue','FaceValue')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('LotApplied','LotApplied')->sortable()->searchable(),
            Column::make('LotReceived','LotReceived')->sortable()->searchable(),
            Column::make('Status','ActionStatusID')->sortable()->searchable(),
            IconColumn::make('Refund', 'IsRefund')
            ->setIcon(function ($row, $value) {
                if($value == 1) {
                    return "heroicon-o-check-circle";
                }
                else{
                    return "heroicon-o-x-circle";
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
