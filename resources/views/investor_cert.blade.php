<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Financial Asset Management Software">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Investor Certificate</title>
    @vite('resources/js/app.js')

  <style>
    @page {
      size: A4;
      margin: 0;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 11px;
      margin: 0;
      padding: 0;
      background-color: #fff;
    }

    .letterhead {
      width: 100%;
      padding: 0px 0px;
    }

    .letterhead table tr td{
      border:none;
    }

    .certificate {
      padding: 16px 60px;
      border-top: none;
      color: black;
    }

    h5 {
      text-align: center;
      font-weight: 700;
      text-transform: uppercase;
      margin: 0 0 10px 0;
      font-size: 15px;
    }

    p {
      text-align: justify;
      margin: 0 0 15px 0;
    }

    .section-title {
      background-color: #eaeaea;
      font-weight: bold;
      padding: 5px 10px;
      margin-top: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;      
    }

    table th, table td {
      padding: 6px 10px;
      vertical-align: middle;
      border: 1px solid #e3e6f0;
    }

    table thead th {
      background-color: #f2f2f2;
      text-align: center;
    }

    .text-end { text-align: right; }
    .fw-bold { font-weight: bold; }

    /* force color printing */
    * {
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
  </style>
</head>

<body>

  <!-- Letterhead (table layout for Dompdf compatibility) -->
  <div class="letterhead">
    <table>
      <tr>
        <td style="width:150px;"> <img src="{{$preview ? public_path('img/HFAML_logo.svg') : asset('img/HFAML_logo.svg')}}" width="150"> </td>
        <td style="color:#004282; font-size:12px;"> Runner Building, 5th floor<br> 138/1 Tejgaon Industrial Area, Dhaka 1208<br> Phone: +88 0170 6634377 Email: info@hfassetmanagement.com<br> Web: www.hfassetmanagement.com </td>
        <td style="width:15px; background-color:#f58220; padding:5px;">&nbsp;</td>
      </tr>
    </table>
  </div>

  <!-- Certificate Body -->
  <div class="certificate">
    <h5>To Whom It May Concern</h5>

    <p>
      This is to certify that <strong>{{$investor->inv_name ?? ''}}</strong> has been maintaining investment units in
      '<strong>{{$investor->fund_name ?? ''}}</strong>' (Open-ended Mutual Fund) managed by
      '<strong>HF Asset Management Ltd.</strong>' (Asset Manager of the Fund) as on
      <strong>{{$end}}</strong>. Details of Investment Information are given below:
    </p>

    <table>
      <tbody>
        <tr>
          <th style="width:30%;">Name and Reg. Code</th>
          <td colspan="3">{{$investor->inv_name ?? ''}} ({{$investor->reg_code ?? ''}})</td>
        </tr>
        <tr>
          <th>BO ID</th>
          <td colspan="3">{{$investor->bo_acc ?? ''}}</td>
        </tr>
        <tr>
          <th>Address</th>
          <td colspan="3">{{$investor->present_address ?? ''}}</td>
        </tr>
        <tr>
          <th>Investment Period</th>
          <td colspan="3">{{$start == '01-Jan-1900' ? 'From beginning' : $start}} to {{$end}}</td>
        </tr>
        <tr>
          <th>Father Name</th>
          <td>{{$investor->father_name ?? ''}}</td>
        </tr>
        <tr>
          <th>Mother Name</th>
          <td>{{$investor->mother_name ?? ''}}</td>
        </tr>      
        <tr>
          <th>Spouse Name</th>
          <td colspan="3">{{$investor->husband_name ?? ''}}</td>
        </tr>
      </tbody>
    </table>

    <table>
      <thead>
        <tr>
          <th>Investment Details</th>
          <th>Units</th>
          <th>Rate</th>
          <th colspan="2">Value (In BDT)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Opening Balance as on {{$start == '01-Jan-1900' ? 'From beginning' : $start}}</td>
          <td class="text-end">{{$investor->opening_balance ?? 0}}</td>
          <td class="text-end">{{$investor->opening_balance == 0 ? 0 : round(($investor->opening_value ?? 0)/($investor->opening_balance ?? 1),2)}}</td>
          <td class="text-end" colspan="2">{{number_format(($investor->opening_value ?? 0),2)}}</td>
        </tr>
        <tr>
          <td>Buy during this period ({{$start == '01-Jan-1900' ? 'From beginning' : $start}} to {{$end}})</td>
          <td class="text-end">{{$investor->buy_units ?? 0}}</td>
          <td class="text-end">{{$investor->buy_units == 0 ? 0 : round(($investor->cost_value ?? 0)/($investor->buy_units ?? 1),3)}}</td>      
          <td class="text-end" colspan="2">{{number_format(($investor->cost_value ?? 0),2)}}</td>
        </tr>
        <tr>
          <td>Surrender/Withdrawal during this period</td>
          <td class="text-end">{{$investor->redeem_units ?? 0}}</td>
          <td class="text-end">{{$investor->redeem_units == 0 ? 0 : round(($investor->redeem_value ?? 0)/($investor->redeem_units ?? 1),3)}}</td>         
          <td class="text-end" colspan="2">{{number_format(($investor->redeem_value ?? 0),2)}}</td>
        </tr>
        <tr>
          <td rowspan="2">Closing Balance as on {{$end}}</td>
          <td class="text-end" rowspan="2">{{$investor->opening_balance + $investor->buy_units - $investor->redeem_units}}</td>
          <td class="text-end">{{($investor->opening_balance + $investor->buy_units - $investor->redeem_units) == 0 ? 0 : round(($investor->opening_value + $investor->cost_value - $investor->redeem_value)/($investor->opening_balance + $investor->buy_units - $investor->redeem_units),2)}}</td>          
          <td class="text-end"><b>Cost Value:</b></td>
          <td class="text-end">{{number_format($investor->opening_value + $investor->cost_value - $investor->redeem_value,2)}}</td>
        </tr>
        <tr class="text-end">
          <td class="text-end">{{round($investor->latest_nav ?? 0,2)}}</td>          
          <td><b>Market Value:</b></td>
          <td>{{number_format((($investor->opening_balance + $investor->buy_units - $investor->redeem_units)*$investor->latest_nav),2)}}</td>
        </tr>
      </tbody>
    </table>

    <table>
      <thead>
        <tr>
          <th>Realized Gain/Loss on Surrender Units</th>
          <th>Units</th>
          <th>Rate</th> 
          <th>Value (In BDT)</th> 
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Buy Value of Surrender Units</td>
          <td>{{$investor->redeem_units ?? 0}}</td>
          <td class="text-end">{{$investor->redeem_units == 0 ? 0 : round(($investor->redeem_value_atCost ?? 0)/($investor->redeem_units ?? 1),3)}}</td>
          <td class="text-end">{{number_format(($investor->redeem_value_atCost ?? 0),2)}}</td>
        </tr>
        <tr>
          <td>Sell Value of Surrender Units</td>
          <td>{{$investor->redeem_units ?? 0}}</td>
          <td class="text-end">{{$investor->redeem_units == 0 ? 0 : round(($investor->redeem_value ?? 0)/($investor->redeem_units ?? 1),3)}}</td>
          <td class="text-end">{{number_format(($investor->redeem_value ?? 0),2)}}</td>
        </tr>
        <tr class="fw-bold">
          <td>Realized Gain/Loss</td>
          <td>{{$investor->redeem_units ?? 0}}</td>
          <td class="text-end">{{$investor->redeem_units == 0 ? 0 : round(($investor->redeem_value - $investor->redeem_value_atCost)/($investor->redeem_units ?? 1),3)}}</td>
          <td class="text-end">{{number_format(($investor->redeem_value - $investor->redeem_value_atCost ?? 0),2)}}</td></tr>
      </tbody>
    </table>

    <table>
      <thead>
        <tr>
          <th>Dividend Information</th>
          <th>Value (In BDT)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>As of Date</td>
          <td class="text-end">{{$investor->holding_date ?? ''}}</td>
        </tr>        
        <tr>
          <td>Dividend Income</td>
          <td class="text-end">{{number_format(($investor->Dividend ?? 0),2)}}</td>
        </tr>
        <tr>
          <td>Tax deducted on Dividend</td>
          <td class="text-end">{{number_format(($investor->TaxDeduct ?? 0),2)}}</td>
        </tr>
      </tbody>
    </table>

    <p style="margin-top:10px; margin-bottom:5px;">
      The account holder’s deposit is invested in units of Mutual Fund and it is registered as an open-end mutual fund 
      in the Bangladesh Securities and Exchange Commission (BSEC) under Securities and Exchange Commission (Mutual Fund) Rules, 2001.</p>
    <p><b>Note: </b>This certificate is a confidential and legal document of subscribing {{$investor->fund_name ?? ''}}. Unauthorized
      use, disclosure or carrying of this document is unlawful and strictly prohibited, and shall be treated with 
      appropriate measure of law. This Certificate will be void as and when any new certificate is issued to the same 
      investor. 
    </p>
    <p class="my-0"><img src="{{$preview ? public_path('img/MD_HFAML_sign.JPG') : asset('img/MD_HFAML_sign.JPG')}}" width="150"></p>
    <p class="my-0"><b>Authorized Signature</b></p>
  </div>

</body>

</html>