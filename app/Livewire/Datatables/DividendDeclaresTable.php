<?php

namespace App\Livewire\Datatables;

use App\Models\OpenFund_tblDividendDeclaration;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class DividendDeclaresTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = OpenFund_tblDividendDeclaration::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('DividendCOAID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('DividendCOAID', 'desc')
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
            Column::make('DividendCOAID','DividendCOAID')->sortable()->searchable(),
            Column::make('Fund','Setup_tblFund_List.FundCode')->sortable()->searchable(),
            Column::make('DividendID','DividendID')->sortable()->searchable(),
            Column::make('RecordDate','RecordDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('EffectiveDate','EffectiveDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Trustee Meeting','TrusteeCommitteMeetingDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('LastNAV','LastNAVpublicationDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Dividend %','DividendPercentage')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('SaleRateForCIP','SaleRateForCIP')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->DividendCOAID, 'id_ky'=>'DividendCOAID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
