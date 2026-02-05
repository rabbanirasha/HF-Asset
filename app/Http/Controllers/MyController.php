<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\DB;
use ZipArchive;
use ZipStream\ZipStream;
use Barryvdh\DomPDF\Facade\Pdf;

class MyController extends Controller
{
    public function index(){
        $number_of_mf = DB::table('Setup_tblFund_List')->count();
        $number_of_investors = DB::table('OpenFund_tblInvestor_List')->count();
        $number_of_fdr =DB::table('Fdr_tblFdrOrder_List') ->selectRaw(" SUM(CASE WHEN isEncash = '1' THEN 1 ELSE 0 END) AS Yes, SUM(CASE WHEN isEncash = '0' THEN 1 ELSE 0 END) AS No ") ->first();
        $number_of_stocks =DB::table('vw_fundPortfolio') ->selectRaw(" COUNT(Ticker) AS Stocks, SUM(case when Total_Unrealized_Gain > 0 then 1 else 0 end) AS Positive,SUM(case when Total_Unrealized_Gain < 0 then 1 else 0 end) AS Negative") ->first();
        $total_of_unit_sales = DB::table('OpenFund_tblSalesDetails')->join('OpenFund_tblSales as A', 'OpenFund_tblSalesDetails.SaleID', '=', 'A.SaleID')->selectRaw('SUM(A.NoofUnits * A.UnitRate) as total_value')->value('total_value');
        $total_units_redeemed = DB::table('OpenFund_tblRedemption')->join('OpenFund_tblSales as A', 'OpenFund_tblRedemption.SaleDetailsID', '=', 'A.SaleID')->selectRaw('SUM(A.NoofUnits) as total_value')->value('total_value');
        $total_units_sold = DB::table('OpenFund_tblSalesDetails')->join('OpenFund_tblSales as A', 'OpenFund_tblSalesDetails.SaleID', '=', 'A.SaleID')->selectRaw('SUM(A.NoofUnits) as total_value')->value('total_value');
        
        $graph_investor = DB::table('OpenFund_tblInvestor_List') ->selectRaw('YEAR(insertTimeStamp) as RegistrationYear, COUNT(RegistrationCode) as RegistrationCount') ->groupByRaw('YEAR(insertTimeStamp)') ->orderBy('RegistrationYear') ->get();
        $graph_nav = DB::table('Acc_tblNAVWithoutTrusteeMgtFee') ->selectRaw('TOP (20) CAST(Date as DATE) as Date_rec,NAV') -> where([['AccCompanyID','=','2'],['WeekDay', '=', '7']]) ->orderBy('Date','DESC') ->get()->sortBy('Date_rec');
        $graph_sales = DB::table('OpenFund_tblSalesDetails')->join('OpenFund_tblSales as A', 'OpenFund_tblSalesDetails.SaleID', '=', 'A.SaleID')->selectRaw('YEAR(A.SaleDate) as sale_year, SUM(A.NoofUnits * A.UnitRate) as sale_total')->groupByRaw('YEAR(A.SaleDate)')->orderBy('sale_year');

        $rows = ['category1','category2','category3','category4'];
        return view('index', compact('rows','number_of_mf','number_of_investors','number_of_fdr','total_of_unit_sales','number_of_stocks','graph_investor','graph_nav','graph_sales','total_units_redeemed','total_units_sold'));
    }

    public function error(){
        return view('error');
    }

    public function reports(){
        return view('reports');
    }

    public function setup(){
        $setup_menus = DB::table('INFORMATION_SCHEMA.TABLES')->select('table_name')->where([ ['table_type', '=', 'BASE TABLE'], ['table_name', 'like', 'Setup_%'] ])->get();
        return view('setup', compact('setup_menus'));
    }

    public function shareLimit($date){

        $formatted_date = date_format(date_create($date),"d-M-Y");
        $query1 = DB::table('Trade_tblBuySell_Allocated_List') ->select( 'InstrumentID', 'BuySaleTypeID', 'FundCOAID', 'Quantity', 'STLDate' );
        $query2 = DB::table('Stock_tblStockReceiveDelivery_List') ->select( 'InstrumentID', DB::raw('ReceiveDeliveryTypeID as BuySaleTypeID'), 'FundCOAID', 'Quantity', DB::raw('Effectivedate as STLDate') );
        $unionQuery = $query1->unionAll($query2);
        $results = DB::query() ->fromSub($unionQuery, 'A') ->join('Market_tblInstrument_List as B', 'A.InstrumentID', '=', 'B.InstrumentID') ->join('Setup_tblFund_List as C', 'A.FundCOAID', '=', 'C.FundCOAID')
            ->select([ DB::raw('A.FundCOAID'), DB::raw('MAX(C.FundName) as Fund'), DB::raw('MAX(B.instrumentCODE) as Ticker'), DB::raw('MAX(B.CDBL_ISIN) as ISIN'), DB::raw(" SUM( CASE WHEN BuySaleTypeID IN ('B','R') THEN Quantity WHEN BuySaleTypeID IN ('S','D') THEN -Quantity ELSE 0 END ) as Total_Qty "), DB::raw(" SUM( CASE WHEN BuySaleTypeID IN ('B','R') THEN Quantity WHEN BuySaleTypeID IN ('S','D') THEN -Quantity WHEN STLDate > GETDATE() THEN -Quantity ELSE 0 END ) as Saleable_Qty ") ])
            ->groupBy('A.FundCOAID', 'A.InstrumentID')
            ->havingRaw(" CAST( SUM( CASE WHEN BuySaleTypeID IN ('B','R') THEN Quantity WHEN BuySaleTypeID IN ('S','D') THEN -Quantity ELSE 0 END ) AS INT ) > 0 ") ->orderBy('A.FundCOAID') ->orderBy('Ticker', 'ASC') ->offset(0) ->get();

        $tblbroker_bo = DB::table('Setup_tblBrokerBOByExchange as A')->join('Setup_tblBrokerageHouse_List as B','A.BrokerCOAID','=','B.BrokerCOAID')->get();
        $broker_ids = $tblbroker_bo ->unique('BrokerCOAID');
        $archive_name = 'share_limit_'.$formatted_date.'.zip';

        return Response::streamDownload(function() use($results, $tblbroker_bo, $formatted_date,$broker_ids){
            $zip = new ZipArchive;
            $tmpFile = tempnam(sys_get_temp_dir(), 'zip');
            $zip->open($tmpFile, ZipArchive::CREATE);
            foreach ($broker_ids as $broker_id) {
                $content = '';
                $file_name = 'share_limit_'.$broker_id->BrokerName.'_'.$formatted_date.'.txt';
                foreach ($results as $row){
                    $line = '';
                    $bo_code = $tblbroker_bo->where('BrokerCOAID', $broker_id->BrokerCOAID)->where('FundCOAID', $row->FundCOAID)->first();
                    if($bo_code){
                        $line = implode('~', [$row->ISIN, $row->Ticker, $bo_code->BOID, $row->Fund, $row->Total_Qty, $row->Saleable_Qty, $bo_code->BOCode, $formatted_date]) . "\n";
                    }
                    $content .= $line;
                }
                $zip->addFromString($file_name, $content);
            }
            $zip->close();
            echo file_get_contents($tmpFile);
            unlink($tmpFile);
        }, $archive_name, [
            'Content-Type' => 'application/zip',
        ]);

    }

    public function investor_certificate(Request $request)
    {
        if (ob_get_length()) {
            ob_end_clean();
        }         

        $start = $request->query('start', '1900-01-01');
        $end   = $request->query('end', now()->format('Y-m-d'));         

        // $investors = DB::table('OpenFund_tblInvestor_List')->get();
        // $investor = DB::table('OpenFund_tblInvestor_List')->first();

        $query = DB::table('OpenFund_tblSalesDetails as A')
            ->select(
                'B.RegistrationID',
                DB::raw('MAX(B.FundCOAID) as fund_code'),
                DB::raw('MAX(B.SaleDate) as max_saledate'),
                DB::raw('MAX(C.RedemptionDate) as max_redeemdate'),
                DB::raw('MAX(E.FundName) as fund_name'),
                DB::raw('MAX(D.RegistrationCode) as reg_code'),
                DB::raw('MAX(D.BOAccNo) as bo_acc'),
                DB::raw('MAX(D.Name) as inv_name'),
                DB::raw('MAX(D.FatherName) as father_name'),
                DB::raw('MAX(D.MotherName) as mother_name'),
                DB::raw('MAX(D.HusbandName) as husband_name'),
                DB::raw('MAX(D.PresentAddress) as present_address'),
                DB::raw('MAX(D.Email) as inv_email'),
                DB::raw("SUM(CASE WHEN B.SaleDate < '{$start}' THEN B.NoofUnits ELSE 0 END) - SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate < '{$start}' THEN B.NoofUnits WHEN C.RedemptionTypeID=2 AND C.RedemptionDate < '{$start}' THEN C.PartialRedemptionAmount ELSE 0 END) as opening_balance"),
                DB::raw("SUM(CASE WHEN B.SaleDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits ELSE 0 END) as buy_units"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount ELSE 0 END) as redeem_units"),
                DB::raw("SUM(CASE WHEN B.SaleDate < '{$start}' THEN B.NoofUnits*B.UnitRate ELSE 0 END) - SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate < '{$start}' THEN B.NoofUnits*C.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate < '{$start}' THEN C.PartialRedemptionAmount*C.UnitRate ELSE 0 END) as opening_value"),
                DB::raw("SUM(CASE WHEN B.SaleDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*B.UnitRate ELSE 0 END) as cost_value"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*C.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount*C.UnitRate ELSE 0 END) as redeem_value"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*B.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount*B.UnitRate ELSE 0 END) as redeem_value_atCost"),
                DB::raw("(SELECT TOP 1 NAVATMARKETPRICE/TOTALNOOFSHARE FROM EOD_Fund_Summary WHERE FundCOAID = MAX(B.FundCOAID) ORDER BY RecordID DESC) as latest_nav"),
                DB::raw('MAX(F.HoldingDate) as holding_date'),
                DB::raw('MAX(F.HoldingNoOfUnits) as holding_units'),
                DB::raw('MAX(F.DividendAmount) as Dividend'),
                DB::raw('MAX(F.TDS) as TaxDeduct')
            )
            ->join('OpenFund_tblSales as B', 'A.SaleID', '=', 'B.SaleID')
            ->leftJoin('OpenFund_tblRedemption as C', 'A.RecordID', '=', 'C.SaleDetailsID')
            ->join('OpenFund_tblInvestor_List as D', 'B.RegistrationID', '=', 'D.RegistrationID')
            ->join('Setup_tblFund_List as E', 'B.FundCOAID', '=', 'E.FundCOAID')
            ->leftJoin(DB::raw("(SELECT InvestorID, MAX(HoldingDate) as HoldingDate, AVG(HoldingNoOfUnits) as HoldingNoOfUnits, SUM(DividendAmount) as DividendAmount, SUM(TDS) as TDS FROM OpenFund_tblDividendDetails WHERE HoldingDate BETWEEN '{$start}' AND '{$end}' GROUP BY InvestorID) as F"), function($join) { $join->on('B.RegistrationID', '=', 'F.InvestorID'); })
            ->groupBy('B.RegistrationID');       
    
        $investor_raw = $query->get();
        // $investor = $investor_raw->firstWhere('RegistrationID',6);
        $investors = $investor_raw;

        $archive_name = 'investor_certificates.zip';
        $zip = new ZipStream(outputName: $archive_name);

        foreach ($investors as $investor) {
            $pdf = PDF::loadView('investor_cert', ['investor'=>$investor,'start'=>date_format(date_create($start),"d-M-Y"),'end'=>date_format(date_create($end),"d-M-Y")]);
            $pdf_content = $pdf->output();
            $file_name = 'Certificate_' . $investor->reg_code . '_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $investor->inv_name) . '.pdf';
            $zip->addFile($file_name, $pdf_content);
        }

        $zip->finish();
        exit();      

        
    }

    public function inv_cert_preview(Request $request){

        $start  = $request->query('start', '1900-01-01');
        $end    = $request->query('end', now()->format('Y-m-d'));
        $reg_code = $request->query('icode', 'HF001');
        $preview = ''; //just a flag whether it's in preview mode   

        // $investors = DB::table('OpenFund_tblInvestor_List')->get();
        // $investor = DB::table('OpenFund_tblInvestor_List')->first();

        $query = DB::table('OpenFund_tblSalesDetails as A')
            ->select(
                'B.RegistrationID',
                DB::raw('MAX(B.FundCOAID) as fund_code'),
                DB::raw('MAX(B.SaleDate) as max_saledate'),
                DB::raw('MAX(C.RedemptionDate) as max_redeemdate'),
                DB::raw('MAX(E.FundName) as fund_name'),
                DB::raw('MAX(D.RegistrationCode) as reg_code'),
                DB::raw('MAX(D.BOAccNo) as bo_acc'),
                DB::raw('MAX(D.Name) as inv_name'),
                DB::raw('MAX(D.FatherName) as father_name'),
                DB::raw('MAX(D.MotherName) as mother_name'),
                DB::raw('MAX(D.HusbandName) as husband_name'),
                DB::raw('MAX(D.PresentAddress) as present_address'),
                DB::raw('MAX(D.Email) as inv_email'),
                DB::raw("SUM(CASE WHEN B.SaleDate < '{$start}' THEN B.NoofUnits ELSE 0 END) - SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate < '{$start}' THEN B.NoofUnits WHEN C.RedemptionTypeID=2 AND C.RedemptionDate < '{$start}' THEN C.PartialRedemptionAmount ELSE 0 END) as opening_balance"),
                DB::raw("SUM(CASE WHEN B.SaleDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits ELSE 0 END) as buy_units"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount ELSE 0 END) as redeem_units"),
                DB::raw("SUM(CASE WHEN B.SaleDate < '{$start}' THEN B.NoofUnits*B.UnitRate ELSE 0 END) - SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate < '{$start}' THEN B.NoofUnits*C.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate < '{$start}' THEN C.PartialRedemptionAmount*C.UnitRate ELSE 0 END) as opening_value"),
                DB::raw("SUM(CASE WHEN B.SaleDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*B.UnitRate ELSE 0 END) as cost_value"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*C.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount*C.UnitRate ELSE 0 END) as redeem_value"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*B.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount*B.UnitRate ELSE 0 END) as redeem_value_atCost"),
                DB::raw("(SELECT TOP 1 NAVATMARKETPRICE/TOTALNOOFSHARE FROM EOD_Fund_Summary WHERE FundCOAID = MAX(B.FundCOAID) ORDER BY RecordID DESC) as latest_nav"),
                DB::raw('MAX(F.HoldingDate) as holding_date'),
                DB::raw('MAX(F.HoldingNoOfUnits) as holding_units'),
                DB::raw('MAX(F.DividendAmount) as Dividend'),
                DB::raw('MAX(F.TDS) as TaxDeduct')
            )
            ->join('OpenFund_tblSales as B', 'A.SaleID', '=', 'B.SaleID')
            ->leftJoin('OpenFund_tblRedemption as C', 'A.RecordID', '=', 'C.SaleDetailsID')
            ->join('OpenFund_tblInvestor_List as D', 'B.RegistrationID', '=', 'D.RegistrationID')
            ->join('Setup_tblFund_List as E', 'B.FundCOAID', '=', 'E.FundCOAID')
            ->leftJoin(DB::raw("(SELECT InvestorID, MAX(HoldingDate) as HoldingDate, AVG(HoldingNoOfUnits) as HoldingNoOfUnits, SUM(DividendAmount) as DividendAmount, SUM(TDS) as TDS FROM OpenFund_tblDividendDetails WHERE HoldingDate BETWEEN '{$start}' AND '{$end}' GROUP BY InvestorID) as F"), function($join) { $join->on('B.RegistrationID', '=', 'F.InvestorID'); })
            ->groupBy('B.RegistrationID');
    
        $investor_raw = $query->get();
        $investor = $investor_raw->firstWhere('reg_code',$reg_code);
        return view('investor_cert', ['investor'=>$investor,'start'=>date_format(date_create($start),"d-M-Y"),'end'=>date_format(date_create($end),"d-M-Y"),'preview'=>$preview]);
    }

    public function inv_cert_data(Request $request){

        $start = $request->query('start', '1900-01-01');
        $end   = $request->query('end', now()->format('Y-m-d'));         

        // $investors = DB::table('OpenFund_tblInvestor_List')->get();
        // $investor = DB::table('OpenFund_tblInvestor_List')->first();

        $query = DB::table('OpenFund_tblSalesDetails as A')
            ->select(
                'B.RegistrationID',
                DB::raw('MAX(B.FundCOAID) as fund_code'),
                DB::raw('MAX(B.SaleDate) as max_saledate'),
                DB::raw('MAX(C.RedemptionDate) as max_redeemdate'),
                DB::raw('MAX(E.FundName) as fund_name'),
                DB::raw('MAX(D.RegistrationCode) as reg_code'),
                DB::raw('MAX(D.BOAccNo) as bo_acc'),
                DB::raw('MAX(D.Name) as inv_name'),
                DB::raw('MAX(D.FatherName) as father_name'),
                DB::raw('MAX(D.MotherName) as mother_name'),
                DB::raw('MAX(D.HusbandName) as husband_name'),
                DB::raw('MAX(D.PresentAddress) as present_address'),
                DB::raw('MAX(D.Email) as inv_email'),
                DB::raw("SUM(CASE WHEN B.SaleDate < '{$start}' THEN B.NoofUnits ELSE 0 END) - SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate < '{$start}' THEN B.NoofUnits WHEN C.RedemptionTypeID=2 AND C.RedemptionDate < '{$start}' THEN C.PartialRedemptionAmount ELSE 0 END) as opening_balance"),
                DB::raw("SUM(CASE WHEN B.SaleDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits ELSE 0 END) as buy_units"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount ELSE 0 END) as redeem_units"),
                DB::raw("SUM(CASE WHEN B.SaleDate < '{$start}' THEN B.NoofUnits*B.UnitRate ELSE 0 END) - SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate < '{$start}' THEN B.NoofUnits*C.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate < '{$start}' THEN C.PartialRedemptionAmount*C.UnitRate ELSE 0 END) as opening_value"),
                DB::raw("SUM(CASE WHEN B.SaleDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*B.UnitRate ELSE 0 END) as cost_value"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*C.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount*C.UnitRate ELSE 0 END) as redeem_value"),
                DB::raw("SUM(CASE WHEN C.RedemptionTypeID=1 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN B.NoofUnits*B.UnitRate WHEN C.RedemptionTypeID=2 AND C.RedemptionDate BETWEEN '{$start}' AND '{$end}' THEN C.PartialRedemptionAmount*B.UnitRate ELSE 0 END) as redeem_value_atCost"),
                DB::raw("(SELECT TOP 1 NAVATMARKETPRICE/TOTALNOOFSHARE FROM EOD_Fund_Summary WHERE FundCOAID = MAX(B.FundCOAID) ORDER BY RecordID DESC) as latest_nav"),
                DB::raw('MAX(F.HoldingDate) as holding_date'),
                DB::raw('MAX(F.HoldingNoOfUnits) as holding_units'),
                DB::raw('MAX(F.DividendAmount) as Dividend'),
                DB::raw('MAX(F.TDS) as TaxDeduct')
            )
            ->join('OpenFund_tblSales as B', 'A.SaleID', '=', 'B.SaleID')
            ->leftJoin('OpenFund_tblRedemption as C', 'A.RecordID', '=', 'C.SaleDetailsID')
            ->join('OpenFund_tblInvestor_List as D', 'B.RegistrationID', '=', 'D.RegistrationID')
            ->join('Setup_tblFund_List as E', 'B.FundCOAID', '=', 'E.FundCOAID')
            ->leftJoin(DB::raw("(SELECT InvestorID, MAX(HoldingDate) as HoldingDate, AVG(HoldingNoOfUnits) as HoldingNoOfUnits, SUM(DividendAmount) as DividendAmount, SUM(TDS) as TDS FROM OpenFund_tblDividendDetails WHERE HoldingDate BETWEEN '{$start}' AND '{$end}' GROUP BY InvestorID) as F"), function($join) { $join->on('B.RegistrationID', '=', 'F.InvestorID'); })
            ->groupBy('B.RegistrationID');
    
        $investors = $query->get()->toArray();
        return view('investor_cert_data', ['investors'=>$investors,'start'=>date_format(date_create($start),"d-M-Y"),'end'=>date_format(date_create($end),"d-M-Y")]);
    }

    public function nav_letter(Request $request){

        $nav_date = $request->query('nav_date', now()->format('Y-m-d')); //$nav_date = $request->query('nav_date', now()->subday()->format('Y-m-d'));
        $effect_date = $request->query('effect_date', now()->addDay()->format('Y-m-d')); //$effect_date = $request->query('effect_date', now()->format('Y-m-d'));
        $letter_no = $request->query('letter_no', 'misc');
        $fund_code = $request->query('fund_code','HFUF');
        $inactive_redemption = $request->query('inactive_redemption','no');

        $query = DB::table('EOD_Fund_Summary as A')
        ->select(
            'A.RecordID', 'B.FundCode', 'B.FundName', 'A.Date', 'A.TOTALNOOFSHARE',
            DB::raw('A.NAVACTUAL as NAV_CP'),
            DB::raw('A.NAVATMARKETPRICE as NAV_MP'),
            DB::raw('A.NAVACTUAL / A.TOTALNOOFSHARE as NAV_CP_PU'),
            DB::raw('A.NAVATMARKETPRICE / A.TOTALNOOFSHARE as NAV_MP_PU')
        )
        ->leftJoin('Setup_tblFund_List as B', 'A.FundCOAID', '=', 'B.FundCOAID')->where('A.Date', '=', $nav_date);

    
        $navdata_raw = $query->get();
        $navdata = $navdata_raw->firstWhere('FundCode',$fund_code);
        return view('nav_letter', ['letter_no'=>$letter_no, 'navdata'=>$navdata, 'inactive_redemption'=>$inactive_redemption,'effect_date'=>date_format(date_create($effect_date),"d F Y"),'nav_date'=>date_format(date_create($nav_date),"d F Y")]);
    }    
    
    
}
