<?php

namespace App\Livewire\Datatables;

use App\Models\Trade_tblBuySell_Allocated_List;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class TradeallocationTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = Trade_tblBuySell_Allocated_List::query();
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
        $fund_filter = DB::table('Trade_tblBuySell_Allocated_List as A')->join('Setup_tblFund_List as B','A.FundCOAID','=','B.FundCOAID')->select('B.FundCOAID','B.FundCode')->get();
        $fund_filter_array[''] = "All";
        foreach ($fund_filter as $item){
            $fund_filter_array[$item->FundCOAID] = $item->FundCode;
        }
        $instr_filter = DB::table('Trade_tblBuySell_Allocated_List as A')->join('Market_tblInstrument_List as B','A.InstrumentID','=','B.InstrumentID')->select('B.InstrumentID','B.instrumentCODE')->get();
        $instr_filter_array[''] = "All";
        foreach ($instr_filter as $item){
            $instr_filter_array[$item->InstrumentID] = $item->instrumentCODE;
        }

        return [
            SelectFilter::make('Fund')
            ->options($fund_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('Trade_tblBuySell_Allocated_List.FundCOAID', $value);
            }),

            SelectFilter::make('Instrument')
            ->options($instr_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('Trade_tblBuySell_Allocated_List.instrumentID', $value);
            }),


        ];
    }

    public function columns(): array
    {
        return [
            Column::make('RecordID','RecordID')->sortable()->searchable(),
            Column::make('TradeDate','TradeDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('SType','BuySaleTypeID')->sortable()->searchable(),
            Column::make('Fund','Setup_tblFund_List.FundCode')->sortable()->searchable(),
            Column::make('InstrumentID','Market_tblInstrument_List.instrumentCODE')->sortable()->searchable(),
            Column::make('Quantity','Quantity')->sortable()->searchable(),
            Column::make('Rate','Rate')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Amount','Amount')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Balance','Balance')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RecordID, 'id_ky'=>'RecordID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
