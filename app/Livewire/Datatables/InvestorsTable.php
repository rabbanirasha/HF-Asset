<?php

namespace App\Livewire\Datatables;

use App\Models\OpenFund_tblInvestor_List;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class InvestorsTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;
    public $dividend_option = array("1" => "Cash", "2" => "CIP");

    public function builder(): Builder
    {
        $query_data = OpenFund_tblInvestor_List::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('RegistrationID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('RegistrationID', 'desc')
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
        $actype_filter = DB::table('OpenFund_tblInvestor_List as A')->join('OpenFund_tblInvestorAccount_Type as B','A.AccountTypeID','=','B.AccountTypeID')->select('B.AccountTypeID','B.TypeName')->get();
        $actype_filter_array[''] = "All";
        foreach ($actype_filter as $item){
            $actype_filter_array[$item->AccountTypeID] = $item->TypeName;
        }

        // $encashed_filter_array[''] = "All";
        // $encashed_filter_array['0'] = "No";
        // $encashed_filter_array['1'] = "Yes";
        $divopt_filter_array_raw = $this->dividend_option;
        $divopt_filter_array_raw[''] = "All";
        $divopt_filter_array = array_reverse($divopt_filter_array_raw);

        return [
            SelectFilter::make('A/C Type')
            ->options($actype_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('AccountTypeID', $value);
            }),

            SelectFilter::make('Dividend Option')
            ->options($divopt_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('DividendOptionType', $value);
            }),

        ];
    }

    public function columns(): array
    {
        return [
            Column::make('RegID','RegistrationID')->sortable()->searchable(),
            Column::make('RegCode','RegistrationCode')->sortable()->searchable(),
            Column::make('A/C Type','OpenFund_tblInvestorAccount_Type.TypeName')->sortable()->searchable(),
            Column::make('Div. Option','DividendOptionType')->sortable()->searchable()->format(fn($value, $row, Column $column) => $this->dividend_option[$value]),
            Column::make('Name','Name')->sortable()->searchable(),
            Column::make('Bank','Setup_tblBank_List.BankCODE')->sortable()->searchable(),
            Column::make('BankAccNo','BankAccountNo')->sortable()->searchable(),
            Column::make('BOAccNo','BOAccNo')->sortable()->searchable(),
            Column::make('TIN','TIN')->sortable()->searchable(),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RegistrationID, 'id_ky'=>'RegistrationID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
