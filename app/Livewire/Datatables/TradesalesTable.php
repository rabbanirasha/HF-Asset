<?php

namespace App\Livewire\Datatables;

use App\Models\Trade_tblBuySell;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class TradesalesTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = Trade_tblBuySell::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('BuySellID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('BuySellID', 'desc')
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
        $fund_filter = DB::table('Trade_tblBuySell')->select('FundCode')->distinct()->get();
        $fund_filter_array[''] = "All";
        foreach ($fund_filter as $item){
            $fund_filter_array[$item->FundCode] = $item->FundCode;
        }
        $instr_filter = DB::table('Trade_tblBuySell')->select('InstrumentCODE')->distinct()->get();
        $instr_filter_array[''] = "All";
        foreach ($instr_filter as $item){
            $instr_filter_array[$item->InstrumentCODE] = $item->InstrumentCODE;
        }
        $trdtype_filter = DB::table('Trade_tblBuySell')->select('BuySellTypeID')->distinct()->get();
        $trdtype_filter_array[''] = "All";
        foreach ($trdtype_filter as $item){
            $trdtype_filter_array[$item->BuySellTypeID] = $item->BuySellTypeID;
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
                $builder->where('BuySellTypeID', $value);
            }),

        ];
    }

    public function columns(): array
    {
        return [
            Column::make('BuySellID','BuySellID')->sortable()->searchable(),
            Column::make('Date','Date')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Time','Time')->sortable()->searchable(),
            Column::make('SType','BuySellTypeID')->sortable()->searchable(),
            Column::make('Fund','FundCode')->sortable()->searchable(),
            Column::make('InstrumentCode','InstrumentCode')->sortable()->searchable(),
            Column::make('Quantity','Quantity')->sortable()->searchable(),
            Column::make('Rate','Rate')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Amount','Amount')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Balance','Balance')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('UserID','UserID')->sortable()->searchable(),
            Column::make('BOID','BOID')->sortable()->searchable(),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->BuySellID, 'id_ky'=>'BuySellID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
