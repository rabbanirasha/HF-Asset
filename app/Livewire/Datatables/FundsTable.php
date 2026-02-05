<?php

namespace App\Livewire\Datatables;

use App\Models\Setup_tblFund_List;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class FundsTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = Setup_tblFund_List::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('FundCOAID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('FundCOAID', 'asc')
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
    //     $fund_filter = DB::table('Fdr_tblFdrOrder_List as A')->join('Setup_tblFund_List as B','A.FundCOAID','=','B.FundCOAID')->select('B.FundCOAID','B.FundCode')->get();
    //     $fund_filter_array[''] = "All";
    //     foreach ($fund_filter as $item){
    //         $fund_filter_array[$item->FundCOAID] = $item->FundCode;
    //     }
    //     $bank_filter_array[''] = "All";
    //     $bank_filter = DB::table('Fdr_tblFdrOrder_List as A')->join('Setup_tblBank_List as B','A.BankID','=','B.BankID')->select('B.BankID','B.BankCODE')->get();
    //     foreach ($bank_filter as $item){
    //         $bank_filter_array[$item->BankID] = $item->BankCODE;
    //     }
    //     $encashed_filter_array[''] = "All";
    //     $encashed_filter_array['0'] = "No";
    //     $encashed_filter_array['1'] = "Yes";

    //     return [
    //         SelectFilter::make('Fund')
    //         ->options($fund_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('FundCOAID', $value);
    //         }),

    //         SelectFilter::make('Bank')
    //         ->options($bank_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('BankID', $value);
    //         }),

    //         SelectFilter::make('Encashed')
    //         ->options($encashed_filter_array)
    //         ->filter(function(Builder $builder, string $value) {
    //             $builder->where('IsEncash', $value);
    //         }),

    //     ];
    // }

    public function columns(): array
    {
        return [
            Column::make('FundCOAID','FundCOAID')->sortable()->searchable(),
            Column::make('FundCode','FundCode')->sortable()->searchable(),
            Column::make('FundName','FundName')->sortable()->searchable(),
            Column::make('Start Date','Startdate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('FundTypeID','FundTypeID')->sortable()->searchable(),
            Column::make('LifeTime (Days)','LifeTimeDays')->sortable()->searchable(),
            Column::make('InitialSize','InitialSize')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,0)),
            Column::make('CurrentSize','CurrentSize')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,0)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->FundCOAID, 'id_ky'=>'FundCOAID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
