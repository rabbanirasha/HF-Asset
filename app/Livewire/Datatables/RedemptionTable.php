<?php

namespace App\Livewire\Datatables;

use App\Models\OpenFund_tblRedemption;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class RedemptionTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = OpenFund_tblRedemption::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('RedemptionID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('RedemptionID', 'desc')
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
        $rtype_filter = DB::table('OpenFund_tblRedemption as A')->join('OpenFund_tblRedemptionType as B','A.RedemptionTypeID','=','B.RedemptionTypeID')->select('B.RedemptionTypeID','B.RedemptionTypeName')->get();
        $rtype_filter_array[''] = "All";
        foreach ($rtype_filter as $item){
            $rtype_filter_array[$item->RedemptionTypeID] = $item->RedemptionTypeName;
        }
        $ptype_filter_array[''] = "All";
        $ptype_filter = DB::table('OpenFund_tblRedemption as A')->join('Acc_tblPaymentType as B','A.PaymentTypeID','=','B.PaymentTypeID')->select('B.PaymentTypeID','B.PaymentType')->get();
        foreach ($ptype_filter as $item){
            $ptype_filter_array[$item->PaymentTypeID] = $item->PaymentType;
        }

        return [
            SelectFilter::make('Redemption Type')
            ->options($rtype_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('OpenFund_tblRedemption.RedemptionTypeID', $value);
            }),

            SelectFilter::make('Payment Type')
            ->options($ptype_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('OpenFund_tblRedemption.PaymentTypeID', $value);
            }),

        ];
    }

    public function columns(): array
    {
        return [
            Column::make('ID','RedemptionID')->sortable()->searchable(),
            Column::make('Redm. Date','RedemptionDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('SaleID.','SaleDetailsID')->sortable()->searchable(),
            Column::make('RegCode.','OpenFund_tblSalesDetails.OpenFund_tblSales.OpenFund_tblInvestor_List.RegistrationCode')->sortable()->searchable(),
            Column::make('Redm. Type','OpenFund_tblRedemptionType.RedemptionTypeName')->sortable()->searchable()->format(fn($value, $row, Column $column) => strtok($value," ")),
            Column::make('Pay Type','Acc_tblPaymentType.PaymentType')->sortable()->searchable(),
            Column::make('Units.','OpenFund_tblSalesDetails.OpenFund_tblSales.NoofUnits')->sortable()->searchable(),
            Column::make('UnitRate','UnitRate')->sortable()->searchable(),
            Column::make('FaceValue','FaceValue')->sortable()->searchable(),
            Column::make('Premium','Premium')->sortable()->searchable(),
            Column::make('Partial Redm.','PartialRedemptionAmount')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
 
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RedemptionID, 'id_ky'=>'RedemptionID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
