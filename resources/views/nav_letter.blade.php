<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Financial Asset Management Software">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NAV Letter</title>
    @vite('resources/js/app.js')

  <style>
    @page {
      size: A4;
      margin: 0;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      margin: 0;
      padding: 0;
      background-color: #fff;
    }
 
    .letterhead {
      width: 100%;
      padding: 0px 0px;
      margin-bottom: 50px;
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
      border: 1px solid black;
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
        <td style="width:150px;"> <img src="{{asset('img/HFAML_logo.svg')}}" width="150"> </td>
        <td style="color:#004282; font-size:12px;"> Runner Building, 5th floor<br> 138/1 Tejgaon Industrial Area, Dhaka 1208<br> Phone: +88 0170 6634377 Email: info@hfassetmanagement.com<br> Web: www.hfassetmanagement.com </td>
        <td style="width:15px; background-color:#f58220; padding:5px;">&nbsp;</td>
      </tr>
    </table>
  </div>

  <!-- Certificate Body -->
  <div class="certificate">

    <p>No. MF / {{$navdata->FundCode}} / {{date_format(date_create($effect_date),"Y")}} / {{$letter_no}} <br>{{$effect_date}}</p>
    <p class="my-4"><b>The Chairman</b><br>Bangladesh Securities and Exchange Commission, <br>Securities Commission Bhaban, Plot: E-6/C, <br>Agargaon, Sher-e-Bangla Nagar, Dhaka 1207 </p>
    <p class="my-4"><b>Kind Attn.: Executive Director (Mutual Fund & SPV Department)</b></p>
    <p class="my-4"><b>Sub: NAV and Price Related Information of {{$navdata->FundName}}</b></p>
    <p>Dear Sir,</p>
    <p>Pursuant to Rule 72 and Rule 73 of সিকিউরিটিজ ও এক্সচেঞ্জ কমিশন (মিউচ্যুয়াল ফান্ড) বিধিমালা, ২০২৫, we are writing to inform you that the unaudited NAV on {{$nav_date}}, on the basis of which the effective Sales Price and Repurchase/Surrender Price of {{$navdata->FundName}} for {{$effect_date}} are as presented below:</p>

    <table class="my-4">
      <thead>
        <tr>
          <th>NAV at Cost Price <br>(Tk)</th>
          <th>NAV at Market Price <br>(Tk)</th>
          <th>NAV at Cost Price Per Unit <br>(Tk)</th>
          <th>NAV at Market Price Per Unit <br>(Tk)</th>
          <th>Sales Price Per Unit <br>(Tk)</th>
          <th>Repurchase / Surrender Price Per Unit <br>(Tk)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-end">{{number_format(($navdata->NAV_CP ?? 0),2)}}</td>          
          <td class="text-end">{{number_format(($navdata->NAV_MP ?? 0),2)}}</td>
          <td class="text-end">{{number_format(($navdata->NAV_CP_PU ?? 0),2)}}</td>
          <td class="text-end">{{number_format(($navdata->NAV_MP_PU ?? 0),2)}}</td>
          <td class="text-end">{{number_format(($navdata->NAV_MP_PU ?? 0),2)}}</td>
          <td class="text-end">{{$inactive_redemption == 'yes' ? '-' : ceiling_excel((number_format(($navdata->NAV_MP_PU),2))*0.98,0.01)}}</td>                           
        </tr>        
      </tbody>
    </table>

    <p style="margin-top:15px; margin-bottom:50px;"> The above NAV and price related information of {{$navdata->FundName}} are forwarded to the Commission for kind information and necessary action. </p>
    <p class="my-4">Thanking you,<br>Sincerely yours,</p>
    <p class="my-0"><img src="{{asset('img/MD_HFAML_sign.JPG')}}" width="150"></p>
    <p style="margin-top:10px;margin-bottom:2px;"><b>Md. Fayekuzzaman</b><br>Managing Director and CEO</p>

    <p style="margin-top:70px;margin-bottom:0px;">CC;&nbsp;</p>
    <ul class="px-3">
      <li>Chief Executive Officer, Dhaka Stock Exchange Ltd, Stock Exchange Building, 9/F Motijheel C/A, Dhaka-1000</li>
      <li>Chief Executive Officer, Chittagong Stock Exchange Ltd, 52-53, Dilkusha C/A, (level-15)&nbsp;</li>
      <li>Deputy General Manager, Trustee Division, Investment Corporation of Bangladesh, Dhaka-1000</li>
      <li>{{$navdata->FundCode == 'HFUF' ? 'Assistant General Manager, Custodian Department, Investment Corporation of Bangladesh, Dhaka-1000' : 'Manager, Custodial Services, BRAC Bank Limited, Dhaka-1208'}}</li>
    </ul>    
  </div>

</body>

</html>