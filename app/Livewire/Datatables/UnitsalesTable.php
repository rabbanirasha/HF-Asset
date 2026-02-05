<?php

namespace App\Livewire\Datatables;

use App\Models\OpenFund_tblSalesDetails;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Columns\IconColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Illuminate\Support\Facades\DB;


class UnitsalesTable extends DataTableComponent
{
    public string $tableName = '';
    public string $table_name;
    public $record;

    public function builder(): Builder
    {
        $query_data = OpenFund_tblSalesDetails::query();
        $this->table_name = $query_data->getModel()->getTable();
        $this->dispatch('table-name-ready', table_name: $this->table_name);
        return $query_data;
    }

    public function configure(): void
    {
        $this
        ->setPrimaryKey('OpenFund_tblSalesDetails.RecordID')
        ->setSearchPlaceholder('Search This Table')
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setDefaultSort('OpenFund_tblSalesDetails.RecordID', 'desc')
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
        $fund_filter = DB::table('OpenFund_tblSales as A')->join('Setup_tblFund_List as B','A.FundCOAID','=','B.FundCOAID')->select('B.FundCOAID','B.FundCode')->get();
        $fund_filter_array[''] = "All";
        foreach ($fund_filter as $item){
            $fund_filter_array[$item->FundCOAID] = $item->FundCode;
        }
        $bank_filter_array[''] = "All";
        $bank_filter = DB::table('OpenFund_tblSales as A')->join('Acc_tblPaymentType as B','A.PaymentTypeID','=','B.PaymentTypeID')->select('B.PaymentTypeID','B.PaymentType')->get();
        foreach ($bank_filter as $item){
            $bank_filter_array[$item->PaymentTypeID] = $item->PaymentType;
        }
        $name_filter_array[''] = "All";
        $name_filter = DB::table('OpenFund_tblSales as A')->join('OpenFund_tblInvestor_List as B','A.RegistrationID','=','B.RegistrationID')->select('B.RegistrationID','B.Name')->orderBy('B.Name', 'asc')->get();
        foreach ($name_filter as $item){
            $name_filter_array[$item->RegistrationID] = $item->Name;
        }

        $status_filter_array[''] = "All";
        $status_filter = DB::table('OpenFund_tblSales as A')->join('OpenFund_tblOrderStatus as B','A.orderStatusID','=','B.orderStatusID')->select('B.orderStatusID','B.orderStatus')->get();
        foreach ($status_filter as $item){
            $status_filter_array[$item->orderStatusID] = $item->orderStatus;
        }

        $cert_filter_array[''] = "All";
        $cert_filter = DB::table('OpenFund_tblSalesDetails as A')->join('OpenFund_tblCertificateStatus as B','A.CertificateStatusID','=','B.statusID')->select('B.statusID','B.statusTypeName')->get();
        foreach ($cert_filter as $item){
            $cert_filter_array[$item->statusID] = $item->statusTypeName;
        }
        

        return [
            SelectFilter::make('Fund')
            ->options($fund_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('OpenFund_tblSales.FundCOAID', $value);
            }),

            SelectFilter::make('Pay Type')
            ->options($bank_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('OpenFund_tblSales.PaymentTypeID', $value);
            }),

            SelectFilter::make('Investor Name')
            ->options($name_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('OpenFund_tblSales.RegistrationID', $value);
            }),

            SelectFilter::make('Order Status')
            ->options($status_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('OpenFund_tblSales.orderStatusID', $value);
            }),

            SelectFilter::make('Certificate Status')
            ->options($cert_filter_array)
            ->filter(function(Builder $builder, string $value) {
                $builder->where('OpenFund_tblSalesDetails.CertificateStatusID', $value);
            }),

        ];
    }

    public function columns(): array
    {
        return [
            Column::make('RecordID','RecordID')->sortable()->searchable(),
            Column::make('SaleDate','OpenFund_tblSales.SaleDate')->sortable()->searchable()->format(fn($value, $row, Column $column) => date_format(date_create($value),"d-m-y")),
            Column::make('Reg Code','OpenFund_tblSales.OpenFund_tblInvestor_List.RegistrationCode')->sortable()->searchable(),
            Column::make('Fund','OpenFund_tblSales.Setup_tblFund_List.FundCode')->sortable()->searchable(),
            Column::make('ChqID','OpenFund_tblSales.ChequeID')->sortable()->searchable(),
            Column::make('Cert. Status','OpenFund_tblCertificateStatus.statusTypeName')->sortable()->searchable(),
            Column::make('Order Status','OpenFund_tblSales.OpenFund_tblOrderStatus.OrderStatus')->sortable()->searchable(),
            Column::make('Cert. Value','CertificateValue')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Units','OpenFund_tblSales.NoofUnits')->sortable()->searchable(),
            Column::make('Premium','OpenFund_tblSales.Premium')->sortable()->searchable(),
            Column::make('UnitRate','OpenFund_tblSales.UnitRate')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($value,2)),
            Column::make('Value','OpenFund_tblSales.UnitRate')->sortable()->searchable()->format(fn($value, $row, Column $column) => number_format($row['OpenFund_tblSales.NoofUnits']*$row['OpenFund_tblSales.UnitRate'],2)),
            Column::make('Action')->label(fn ($row, Column $column) => view('livewire.datatable-action-column')->with(['rec_id' => $row->RecordID, 'id_ky'=>'RecordID', 't_name' => $this->table_name]))->html(),
        ];
    }
}
