<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportPreview extends Component
{
    public $from_date_current, $from_date_compare, $to_date_current, $to_date_compare, $fund_name, $report_name;
    public $current_period, $compare_period;
    public $balance_sheet_rows_grp = null;
    public $enableComparative = true;
    public $enableAsof = false;

    public function previewReport()
    {
        $balance_sheet_rows = collect();
        
        if ($this->report_name == "Balance Sheet"){
            if (!$this->from_date_compare && !$this->to_date_compare){
                $balance_sheet_rows = DB::table('Acc_tblGLEDGER')
                ->selectRaw('Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName,SUM(Case when DrCr=1 then Amount when DrCr=0 then -Amount end) as Balance_CurrentPeriod')
                ->leftJoin('Acc_tblCOA','Acc_tblCOA.COAID','=','Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType','Acc_tblAccType.AccTypeID','=','Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID','=',$this->fund_name)
                ->where('Acc_tblAccType.AccTypeName','!=','INCOME')
                ->where('Acc_tblAccType.AccTypeName','!=','EXPENSE')
                ->when($this->from_date_current && $this->to_date_current, function ($query) { $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_current, $this->to_date_current]); })
                ->when($this->from_date_current && !$this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_current); })
                ->when(!$this->from_date_current && $this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_current); })
                ->groupBy('Acc_tblCOA.COAName','Acc_tblAccType.AccTypeName')
                ->havingRaw('ABS(SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END)) >=0.05')
                ->orderBy('Acc_tblAccType.AccTypeName','asc')
                ->orderBy('Acc_tblCOA.COAName','asc')
                ->get();

                $this->current_period = $this->from_date_current != "" && $this->to_date_current != "" ? 'Current Period: '.$this->from_date_current.' to '.$this->to_date_current : 'As of '.date('d-m-Y');
            }

            if (($this->from_date_compare && !$this->to_date_compare) || (!$this->from_date_compare && $this->to_date_compare) || ($this->from_date_compare && $this->to_date_compare)){
                $query1 = DB::table('Acc_tblGLEDGER')
                ->selectRaw('Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName, SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END) AS Balance_CurrentPeriod, 0 AS Balance_ComparePeriod')
                ->leftJoin('Acc_tblCOA', 'Acc_tblCOA.COAID', '=', 'Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType', 'Acc_tblAccType.AccTypeID', '=', 'Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID', '=', $this->fund_name)
                ->where('Acc_tblAccType.AccTypeName','!=','INCOME')
                ->where('Acc_tblAccType.AccTypeName','!=','EXPENSE')
                ->when($this->from_date_current && $this->to_date_current, fn($query) => $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_current, $this->to_date_current]))
                ->when($this->from_date_current && !$this->to_date_current, fn($query) => $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_current))
                ->when(!$this->from_date_current && $this->to_date_current, fn($query) => $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_current))
                ->groupBy('Acc_tblCOA.COAName', 'Acc_tblAccType.AccTypeName')
                ->havingRaw('ABS(SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END)) >= 0.05');
            
                $query2 = DB::table('Acc_tblGLEDGER')
                ->selectRaw('Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName, 0 AS Balance_CurrentPeriod, SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END) AS Balance_ComparePeriod')
                ->leftJoin('Acc_tblCOA', 'Acc_tblCOA.COAID', '=', 'Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType', 'Acc_tblAccType.AccTypeID', '=', 'Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID', '=', $this->fund_name)
                ->where('Acc_tblAccType.AccTypeName','!=','INCOME')
                ->where('Acc_tblAccType.AccTypeName','!=','EXPENSE')
                ->when($this->from_date_compare && $this->to_date_compare, fn($query) => $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_compare, $this->to_date_compare]))
                ->when($this->from_date_compare && !$this->to_date_compare, fn($query) => $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_compare))
                ->when(!$this->from_date_compare && $this->to_date_compare, fn($query) => $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_compare))
                ->groupBy('Acc_tblCOA.COAName', 'Acc_tblAccType.AccTypeName')
                ->havingRaw('ABS(SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END)) >= 0.05');
            
                $balance_sheet_rows = DB::query()
                ->selectRaw('COAName, AccTypeName, SUM(Balance_CurrentPeriod) AS Balance_CurrentPeriod, SUM(Balance_ComparePeriod) AS Balance_ComparePeriod')
                ->fromSub($query1->union($query2), 'combined_data')
                ->groupBy('COAName', 'AccTypeName')
                ->orderBy('AccTypeName')
                ->orderBy('COAName')
                ->get();

                $this->current_period = $this->from_date_current != "" && $this->to_date_current != "" ? 'Current Period: '.$this->from_date_current.' to '.$this->to_date_current : 'As of: '.date('d-m-Y');
                $this->compare_period = $this->from_date_compare != "" && $this->to_date_compare != "" ? 'Compare Period: '.$this->from_date_compare.' to '.$this->to_date_compare : 'As of: '.date('d-m-Y');
            
            
            }

            $this->balance_sheet_rows_grp = $balance_sheet_rows->groupBy('AccTypeName'); 
        }

        if ($this->report_name == "Income Statement"){
            if (!$this->from_date_compare && !$this->to_date_compare){
                $balance_sheet_rows = DB::table('Acc_tblGLEDGER')
                ->selectRaw('Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName,SUM(Case when DrCr=1 then Amount when DrCr=0 then -Amount end) as Balance_CurrentPeriod')
                ->leftJoin('Acc_tblCOA','Acc_tblCOA.COAID','=','Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType','Acc_tblAccType.AccTypeID','=','Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID','=',$this->fund_name)
                ->whereIn('Acc_tblAccType.AccTypeName',['INCOME','EXPENSE'])
                ->when($this->from_date_current && $this->to_date_current, function ($query) { $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_current, $this->to_date_current]); })
                ->when($this->from_date_current && !$this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_current); })
                ->when(!$this->from_date_current && $this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_current); })
                ->groupBy('Acc_tblCOA.COAName','Acc_tblAccType.AccTypeName')
                ->havingRaw('ABS(SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END)) >=0.05')
                ->orderBy('Acc_tblAccType.AccTypeName','asc')
                ->orderBy('Acc_tblCOA.COAName','asc')
                ->get();

                $this->current_period = $this->from_date_current != "" && $this->to_date_current != "" ? 'Current Period: '.$this->from_date_current.' to '.$this->to_date_current : 'As of '.date('d-m-Y');
            }

            if (($this->from_date_compare && !$this->to_date_compare) || (!$this->from_date_compare && $this->to_date_compare) || ($this->from_date_compare && $this->to_date_compare)){
                $query1 = DB::table('Acc_tblGLEDGER')
                ->selectRaw('Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName, SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END) AS Balance_CurrentPeriod, 0 AS Balance_ComparePeriod')
                ->leftJoin('Acc_tblCOA', 'Acc_tblCOA.COAID', '=', 'Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType', 'Acc_tblAccType.AccTypeID', '=', 'Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID', '=', $this->fund_name)
                ->whereIn('Acc_tblAccType.AccTypeName',['INCOME','EXPENSE'])
                ->when($this->from_date_current && $this->to_date_current, fn($query) => $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_current, $this->to_date_current]))
                ->when($this->from_date_current && !$this->to_date_current, fn($query) => $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_current))
                ->when(!$this->from_date_current && $this->to_date_current, fn($query) => $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_current))
                ->groupBy('Acc_tblCOA.COAName', 'Acc_tblAccType.AccTypeName')
                ->havingRaw('ABS(SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END)) >= 0.05');
            
                $query2 = DB::table('Acc_tblGLEDGER')
                ->selectRaw('Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName, 0 AS Balance_CurrentPeriod, SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END) AS Balance_ComparePeriod')
                ->leftJoin('Acc_tblCOA', 'Acc_tblCOA.COAID', '=', 'Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType', 'Acc_tblAccType.AccTypeID', '=', 'Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID', '=', $this->fund_name)
                ->whereIn('Acc_tblAccType.AccTypeName',['INCOME','EXPENSE'])
                ->when($this->from_date_compare && $this->to_date_compare, fn($query) => $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_compare, $this->to_date_compare]))
                ->when($this->from_date_compare && !$this->to_date_compare, fn($query) => $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_compare))
                ->when(!$this->from_date_compare && $this->to_date_compare, fn($query) => $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_compare))
                ->groupBy('Acc_tblCOA.COAName', 'Acc_tblAccType.AccTypeName')
                ->havingRaw('ABS(SUM(CASE WHEN DrCr = 1 THEN Amount WHEN DrCr = 0 THEN -Amount END)) >= 0.05');
            
                $balance_sheet_rows = DB::query()
                ->selectRaw('COAName, AccTypeName, SUM(Balance_CurrentPeriod) AS Balance_CurrentPeriod, SUM(Balance_ComparePeriod) AS Balance_ComparePeriod')
                ->fromSub($query1->union($query2), 'combined_data')
                ->groupBy('COAName', 'AccTypeName')
                ->orderBy('AccTypeName')
                ->orderBy('COAName')
                ->get();

                $this->current_period = $this->from_date_current != "" && $this->to_date_current != "" ? 'Current Period: '.$this->from_date_current.' to '.$this->to_date_current : 'As of: '.date('d-m-Y');
                $this->compare_period = $this->from_date_compare != "" && $this->to_date_compare != "" ? 'Compare Period: '.$this->from_date_compare.' to '.$this->to_date_compare : 'As of: '.date('d-m-Y');
            
            
            }

            $this->balance_sheet_rows_grp = $balance_sheet_rows->groupBy('AccTypeName'); 
        }

        if ($this->report_name == "Trial Balance"){
            if (!$this->from_date_compare && !$this->to_date_compare){
                $balance_sheet_rows = DB::table('Acc_tblGLEDGER')
                ->selectRaw("Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName,SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '0' THEN Acc_tblGLEDGER.Amount END, 0)) as Debit_current, SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '1' THEN Acc_tblGLEDGER.Amount END, 0)) as Credit_current")
                ->leftJoin('Acc_tblCOA','Acc_tblCOA.COAID','=','Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType','Acc_tblAccType.AccTypeID','=','Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID','=',$this->fund_name)
                ->when($this->from_date_current && $this->to_date_current, function ($query) { $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_current, $this->to_date_current]); })
                ->when($this->from_date_current && !$this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_current); })
                ->when(!$this->from_date_current && $this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_current); })
                ->groupBy('Acc_tblCOA.COAName','Acc_tblAccType.AccTypeName')
                ->havingRaw("SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '0' THEN Acc_tblGLEDGER.Amount END, 0))>0 AND SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '1' THEN Acc_tblGLEDGER.Amount END, 0)) > 0")
                ->orderBy('Acc_tblAccType.AccTypeName','asc')
                ->orderBy('Acc_tblCOA.COAName','asc')
                ->get();

                $this->current_period = $this->from_date_current != "" && $this->to_date_current != "" ? 'Current Period: '.$this->from_date_current.' to '.$this->to_date_current : 'As of '.date('d-m-Y');
            }

            if (($this->from_date_compare && !$this->to_date_compare) || (!$this->from_date_compare && $this->to_date_compare) || ($this->from_date_compare && $this->to_date_compare)){
                $query1 = DB::table('Acc_tblGLEDGER')
                ->selectRaw("Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName,SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '0' THEN Acc_tblGLEDGER.Amount END, 0)) as Debit_current, SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '1' THEN Acc_tblGLEDGER.Amount END, 0)) as Credit_current, 0 as Debit_compare, 0 as Credit_compare")
                ->leftJoin('Acc_tblCOA','Acc_tblCOA.COAID','=','Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType','Acc_tblAccType.AccTypeID','=','Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID','=',$this->fund_name)
                ->when($this->from_date_current && $this->to_date_current, function ($query) { $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_current, $this->to_date_current]); })
                ->when($this->from_date_current && !$this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_current); })
                ->when(!$this->from_date_current && $this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_current); })
                ->groupBy('Acc_tblCOA.COAName','Acc_tblAccType.AccTypeName')
                ->havingRaw("SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '0' THEN Acc_tblGLEDGER.Amount END, 0))>0 AND SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '1' THEN Acc_tblGLEDGER.Amount END, 0)) > 0");
            
                $query2 = DB::table('Acc_tblGLEDGER')
                ->selectRaw("Acc_tblCOA.COAName, Acc_tblAccType.AccTypeName,0 as Debit_current, 0 as Credit_current,SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '0' THEN Acc_tblGLEDGER.Amount END, 0)) as Debit_compare, SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '1' THEN Acc_tblGLEDGER.Amount END, 0)) as Credit_compare")
                ->leftJoin('Acc_tblCOA','Acc_tblCOA.COAID','=','Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType','Acc_tblAccType.AccTypeID','=','Acc_tblCOA.AccTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID','=',$this->fund_name)
                ->when($this->from_date_compare && $this->to_date_compare, function ($query) { $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_compare, $this->to_date_compare]); })
                ->when($this->from_date_compare && !$this->to_date_compare, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_compare); })
                ->when(!$this->from_date_compare && $this->to_date_compare, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_compare); })
                ->groupBy('Acc_tblCOA.COAName','Acc_tblAccType.AccTypeName')
                ->havingRaw("SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '0' THEN Acc_tblGLEDGER.Amount END, 0))>0 AND SUM(ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '1' THEN Acc_tblGLEDGER.Amount END, 0)) > 0");
            
                $balance_sheet_rows = DB::query()
                ->selectRaw('COAName, AccTypeName, SUM(Debit_current) AS Debit_current,SUM(Debit_compare) AS Debit_compare, SUM(Credit_current) AS Credit_current,SUM(Credit_compare) AS Credit_compare')
                ->fromSub($query1->union($query2), 'combined_data')
                ->groupBy('COAName', 'AccTypeName')
                ->orderBy('AccTypeName')
                ->orderBy('COAName')
                ->get();

                $this->current_period = $this->from_date_current != "" && $this->to_date_current != "" ? 'Current Period: '.$this->from_date_current.' to '.$this->to_date_current : 'As of: '.date('d-m-Y');
                $this->compare_period = $this->from_date_compare != "" && $this->to_date_compare != "" ? 'Compare Period: '.$this->from_date_compare.' to '.$this->to_date_compare : 'As of: '.date('d-m-Y');
            
            
            }

            $this->balance_sheet_rows_grp = $balance_sheet_rows->groupBy('AccTypeName'); 
        }

        if ($this->report_name == "General Ledger"){
            if (!$this->from_date_compare && !$this->to_date_compare){
                $balance_sheet_rows = DB::table('Acc_tblGLEDGER')
                ->selectRaw("TranDate, Acc_tblCOA.COAName, Remarks,Acc_tblAccType.AccTypeName,Acc_tblVoucherType.VoucherTypeName, VoucherNo, ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '0' THEN Acc_tblGLEDGER.Amount END, 0) as Debit, ISNULL(CASE Acc_tblGLEDGER.DrCr WHEN '1' THEN Acc_tblGLEDGER.Amount END, 0) as Credit")
                ->leftJoin('Acc_tblCOA','Acc_tblCOA.COAID','=','Acc_tblGLEDGER.COAID')
                ->leftJoin('Acc_tblAccType','Acc_tblAccType.AccTypeID','=','Acc_tblCOA.AccTypeID')
                ->leftJoin('Acc_tblVoucherType','Acc_tblVoucherType.VoucherTypeID','=','Acc_tblGLEDGER.VoucherTypeID')
                ->where('Acc_tblGLEDGER.AccCompanyID','=',$this->fund_name)
                ->when($this->from_date_current && $this->to_date_current, function ($query) { $query->whereBetween('Acc_tblGLEDGER.TranDate', [$this->from_date_current, $this->to_date_current]); })
                ->when($this->from_date_current && !$this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '>=', $this->from_date_current); })
                ->when(!$this->from_date_current && $this->to_date_current, function ($query) { $query->where('Acc_tblGLEDGER.TranDate', '<=', $this->to_date_current); })
                ->orderBy('Acc_tblAccType.AccTypeName','asc')
                ->orderBy('TranDate','asc')
                ->get();

                $this->current_period = $this->from_date_current != "" && $this->to_date_current != "" ? 'Current Period: '.$this->from_date_current.' to '.$this->to_date_current : 'As of '.date('d-m-Y');
            }

            $this->balance_sheet_rows_grp = $balance_sheet_rows->groupBy('AccTypeName'); 
        }
    }

    public function updatedEnableAsof()
    {
        $this->from_date_current = $this->enableAsof ? '' : now()->startOfYear()->format('Y-m-d');
        $this->from_date_compare = $this->enableAsof ? '' : now()->startOfYear()->format('Y-m-d');
    }

    public function updatedEnableComparative()
    {
        $this->from_date_compare = !$this->enableComparative ? '' : now()->startOfYear()->format('Y-m-d');
        $this->to_date_compare = !$this->enableComparative ? '' : now()->subDay()->format('Y-m-d');

        if ($this->enableComparative == false){
            $this->compare_period = '';
        }
    }

    public function updatedReportName()
    {
        if ($this->report_name == "General Ledger") {
            $this->enableComparative = false;
            $this->updatedEnableComparative();
        } 
        else {
            $this->enableComparative = true;
            $this->updatedEnableComparative();
        }
    }

    // public function close(){
    //     $this->reset();
    //     $this->from_date_current = now()->startOfYear()->format('Y-m-d');
    //     $this->from_date_compare = now()->startOfYear()->format('Y-m-d');
    //     $this->to_date_current = now()->format('Y-m-d');
    //     $this->to_date_compare = now()->subDay()->format('Y-m-d');
    // }

    public function mount()
    {
        $this->from_date_current = now()->startOfYear()->format('Y-m-d');
        $this->from_date_compare = now()->startOfYear()->format('Y-m-d');
        $this->to_date_current = now()->format('Y-m-d');
        $this->to_date_compare = now()->subDay()->format('Y-m-d');
    }

    public function render()
    {
        return view('livewire.report-preview');
    }
}
