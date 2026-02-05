<?php

namespace App\Livewire\Datatables;

use App\Models\OpenFund_tblDividendDetails;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class DividendsTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = OpenFund_tblDividendDetails::query();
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
        ->setDefaultSort('OpenFund_tblDividendDetails.RecordID', 'desc')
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
    //     $fund_filter = DB::table('vw_fundTradeLedger')->select('FundCode')->distinct()->get();
    //     $fund_filter_array[''] = "All";
    //     foreach ($fund_filter as $item){
    //         $fund_filter_array[$item->FundCode] = $item->FundCode;
    //     }
    //     $instr_filter = DB::table('vw_fundTradeLedger')->select('InstrumentCODE')->distinct()->get();
    //     $instr_filter_array[''] = "All";
    //     foreach ($instr_filter as $item){
    //         $instr_filter_array[$item->InstrumentCODE] = $item->InstrumentCODE;
    //     }
    //     $trdtype_filter = DB::table('vw_fundTradeLedger')->select('BuySaleTypeID')->distinct()->get();
    //     $trdtype_filter_array[''] = "All";
    //     foreach ($trdtype_filter as $item){
    //         $trdtype_filter_array[$item->BuySaleTypeID] = $item->BuySaleTypeID;
    //     }

    //     return [
    //         SelectFilter::make('Fund')
    //         ->options($fund_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('FundCode', $value);
    //         }),

    //         SelectFilter::make('Instrument')
    //         ->options($instr_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('InstrumentCODE', $value);
    //         }),

    //         SelectFilter::make('Trade Type')
    //         ->options($trdtype_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('BuySaleTypeID', $value);
    //         }),

    //     ];
    // }

    public function columns(): array
    {
        return [
            Column::make('Rec. ID','RecordID')->sortable()->searchable(),
            Column::make('Rec Date','OpenFund_tblDividendDeclaration.RecordDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Eff Date','OpenFund_tblDividendDeclaration.EffectiveDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Dividend Name','OpenFund_tblDividendDeclaration.DividendID')->sortable()->searchable(),
            Column::make('RegCode','OpenFund_tblInvestor_List.RegistrationCode')->sortable()->searchable(),
            Column::make('Holding Units','HoldingNoOfUnits')->sortable()->searchable(),
            Column::make('Dividend Unit','DividendUnit')->sortable()->searchable(),
            Column::make('Dividend Amount','DividendAmount')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Dividend %','OpenFund_tblDividendDeclaration.DividendPercentage')->sortable()->searchable(),
            Column::make('Tax Deduct','TDS')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RecordID, 'id_ky'=>'RecordID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
