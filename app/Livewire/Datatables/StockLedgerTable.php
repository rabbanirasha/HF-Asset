<?php

namespace App\Livewire\Datatables;

use App\Models\vw_fundTradeLedger;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class StockLedgerTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = vw_fundTradeLedger::query();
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
        $fund_filter = DB::table('vw_fundTradeLedger')->select('FundCode')->distinct()->get();
        $fund_filter_array[''] = "All";
        foreach ($fund_filter as $item){
            $fund_filter_array[$item->FundCode] = $item->FundCode;
        }
        $instr_filter = DB::table('vw_fundTradeLedger')->select('InstrumentCODE')->distinct()->get();
        $instr_filter_array[''] = "All";
        foreach ($instr_filter as $item){
            $instr_filter_array[$item->InstrumentCODE] = $item->InstrumentCODE;
        }
        $trdtype_filter = DB::table('vw_fundTradeLedger')->select('BuySaleTypeID')->distinct()->get();
        $trdtype_filter_array[''] = "All";
        foreach ($trdtype_filter as $item){
            $trdtype_filter_array[$item->BuySaleTypeID] = $item->BuySaleTypeID;
        }

        return [
            SelectFilter::make('Fund')
            ->options($fund_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('FundCode', $value);
            }),

            SelectFilter::make('Instrument')
            ->options($instr_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('InstrumentCODE', $value);
            }),

            SelectFilter::make('Trade Type')
            ->options($trdtype_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('BuySaleTypeID', $value);
            }),

        ];
    }

    public function columns(): array
    {
        return [
            Column::make('Rec. ID','RecordID')->sortable()->searchable(),
            Column::make('TradeDate','TradeDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('STLDate','STLDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('InstrumentCODE','InstrumentCODE')->sortable()->searchable(),
            Column::make('FundCode','FundCode')->sortable()->searchable(),
            Column::make('Type','BuySaleTypeID')->sortable()->searchable(),
            Column::make('Quantity','Quantity')->sortable()->searchable(),
            Column::make('Rate','Rate')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Brokerage','Brokerage')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Amount','amount')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RecordID, 'id_ky'=>'RecordID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
