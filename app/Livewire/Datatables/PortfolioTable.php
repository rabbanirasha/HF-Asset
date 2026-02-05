<?php

namespace App\Livewire\Datatables;

use App\Models\vw_fundPortfolio;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class PortfolioTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = vw_fundPortfolio::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('PID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('PID', 'asc')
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
        $fund_filter = DB::table('vw_fundPortfolio as A')->join('Setup_tblFund_List as B','A.FundCOAID','=','B.FundCOAID')->select('B.FundCOAID','B.FundCode')->get();
        $fund_filter_array[''] = "All";
        foreach ($fund_filter as $item){
            $fund_filter_array[$item->FundCOAID] = $item->FundCode;
        }
        // $bank_filter_array[''] = "All";
        // $bank_filter = DB::table('Fdr_tblFdrOrder_List as A')->join('Setup_tblBank_List as B','A.BankID','=','B.BankID')->select('B.BankID','B.BankCODE')->get();
        // foreach ($bank_filter as $item){
        //     $bank_filter_array[$item->BankID] = $item->BankCODE;
        // }
        // $encashed_filter_array[''] = "All";
        // $encashed_filter_array['0'] = "No";
        // $encashed_filter_array['1'] = "Yes";

        return [
            SelectFilter::make('Fund')
            ->options($fund_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('vw_fundPortfolio.FundCOAID', $value);
            }),

            // SelectFilter::make('Bank')
            // ->options($bank_filter_array)
            // ->filter(function(Builder $builder, string $value) {
            //     $builder->where('BankID', $value);
            // }),

            // SelectFilter::make('Encashed')
            // ->options($encashed_filter_array)
            // ->filter(function(Builder $builder, string $value) {
            //     $builder->where('IsEncash', $value);
            // }),

        ];
    }

    public function columns(): array
    {
        return [
            Column::make('PID','PID')->sortable()->searchable(),
            Column::make('Fund','Setup_tblFund_List.FundCode')->sortable()->searchable(),
            Column::make('Ticker','Ticker')->sortable()->searchable()->format(fn($value, $row, Column $column) => substr($value,0,10)),
            Column::make('Trades','#_of_Trades')->sortable()->searchable(),
            Column::make('Qty','Total_Qty')->sortable()->searchable(),
            Column::make('Saleable Qty','Saleable_Qty')->sortable()->searchable(),
            Column::make('Avg Cost','Avg_Cost')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Cost Value','Total_Cost_Value')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Mkt Rate','Market_Price')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Mkt Value','Total_Market_Value')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Unrealized Gain','Total_Unrealized_Gain')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Gain %','Gain_percent')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Exposure %','Exposure_percent')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->PID, 'id_ky'=>'PID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
