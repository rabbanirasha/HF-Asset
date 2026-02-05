<?php

namespace App\Livewire\Datatables;

use App\Models\Acc_tblCOA;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class CoaTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = Acc_tblCOA::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('COAID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('COAID', 'desc')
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
        $acctype_filter = DB::table('Acc_tblCOA as A')->join('Acc_tblAccType as B','A.AccTypeID','=','B.AccTypeID')->select('B.AccTypeID','B.AccTypeName')->get();
        $acctype_filter_array[''] = "All";
        foreach ($acctype_filter as $item){
            $acctype_filter_array[$item->AccTypeID] = $item->AccTypeName;
        }

        return [
            SelectFilter::make('Account Type')
            ->options($acctype_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('Acc_tblCOA.AccTypeID', $value);
            }),

        ];
    }

    public function columns(): array
    {
        return [
            Column::make('CoA ID','COAID')->sortable()->searchable(),
            Column::make('CoA Name.','COAName')->sortable()->searchable(),
            Column::make('Parent CoA ID','ParentCOAID')->sortable()->searchable(),
            Column::make('Template CoA ID','TemplateCOAID')->sortable()->searchable(),
            Column::make('Acc Type','Acc_tblAccType.AccTypeName')->sortable()->searchable(),
            Column::make('Timestamp','TimeStamp')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            IconColumn::make('Has Child','HasChild')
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
            IconColumn::make('Active','IsActive')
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
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->COAID, 'id_ky'=>'COAID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
