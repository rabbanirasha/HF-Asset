<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark p-2"><strong>Reports</strong></h3>
        <div class="col d-flex align-items-center justify-content-end flex-wrap">
            <div class="form-check form-switch text-black mx-2"> <input class="form-check-input border border-2 border-primary" type="checkbox" role="switch" id="switchComparative" wire:model.live="enableComparative"> <label class="form-check-label" for="switchComparative">Comparative</label> </div>
            <div class="form-check form-switch text-black mx-2"> <input class="form-check-input border border-2 border-primary" type="checkbox" role="switch" id="switchAsof" wire:model.live="enableAsof"> <label class="form-check-label" for="switchAsof">As of</label> </div>
            <div class="d-inline-flex">
                <div class="ms-1"><button class="btn btn-primary" role="button" wire:click="previewReport"><i class="fas fa-eye"></i>&nbsp;<strong>PREVIEW</strong></button></div>
                <div class="ms-1"><button class="btn btn-primary" role="button" id="exportpdf_button"><i class="fas fa-file-pdf"></i>&nbsp;<strong>PDF</strong></button></div>
                <div class="ms-1"><button class="btn btn-primary" role="button" id="exportexcel_button"><i class="fas fa-file-excel"></i>&nbsp;<strong>XLSX</strong></button></div>
            </div>
        </div>  
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-md-5">
            <div class="row gy-3 gx-2 row-cols-1 row-cols-md-2 row-cols-lg-4 mb-5">
                <div class="col d-flex flex-column border-end p-2">
                    <label class="form-label" for="email"><strong>Current Period</strong></label>
                    <div class="d-inline-flex text-black">
                        <input class="form-control mr-1" style="min-width:5px;" type="date" wire:model="from_date_current" {{ $enableAsof ? 'disabled' : '' }}>
                        <p class="my-auto">&nbsp;to&nbsp;</p>
                        <input class="form-control mr-1" style="min-width:5px;" type="date" wire:model="to_date_current">
                    </div>
                </div>
                <div class="col d-flex flex-column border-end p-2 {{ !$enableComparative ? 'd-none' : '' }}">
                    <label class="form-label" for="email"><strong>Compare Period</strong></label>
                    <div class="d-inline-flex text-black">
                        <input class="form-control mr-1" style="min-width:5px;" type="date" wire:model="from_date_compare" {{ ($enableAsof || !$enableComparative) ? 'disabled' : '' }}>
                        <p class="my-auto">&nbsp;to&nbsp;</p>
                        <input class="form-control mr-1" style="min-width:5px;" type="date" wire:model="to_date_compare" {{ !$enableComparative ? 'disabled' : '' }}>
                    </div>
                </div>
                <div class="col border-end p-2">
                        <div class="mb-3">
                            <label class="form-label" for="email"><strong>Name of Report</strong></label>
                            <select class="form-select text-black" wire:model.live="report_name">
                                <option selected>Choose...</option>
                                <optgroup label="Accounting">
                                    <option value="Balance Sheet">Balance Sheet</option>
                                    <option value="Income Statement">Income Statement</option>
                                    <option value="Trial Balance">Trial Balance</option>
                                    <option value="General Ledger">General Ledger</option>
                                    <option value="Cashflow Statement">Cashflow Statement</option>
                                </optgroup>
                                <optgroup label="Asset Management">
                                    <option value="PF">Fund Portfolio</option>
                                    <option value="FDR">FDR Summary</option>
                                    <option value="NAV">NAV Summary</option>
                                    <option value="PL">Fund Realize Profit/Loss</option>
                                </optgroup>
                            </select>
                        </div>
                </div>
                <div class="col p-2">
                        <div class="mb-3">
                            <label class="form-label" for="email"><strong>Fund Name</strong></label>
                            <select class="form-select text-black" wire:model="fund_name">
                                <option selected>Choose...</option>
                                <option value="1">HF Own Portfolio</option>
                                <option value="2">HFUF</option>
                                <option value="3">HFACMEUF</option>
                                <option value="4">HFSUF</option>
                            </select>
                        </div>
                </div>
            </div>
            @php
            $fundNames = [ 1 => 'HF Own Portfolio', 2 => 'HF Unit Fund', 3 => 'HF ACME Employees Unit Fund', 4 => 'HF Shariah Unit Fund', ''=>''];
            @endphp
            <div class="row">
                <div class="col-12 col-lg-10 col-xl-8 mx-auto table-responsive text-end">
                    <div wire:loading class="spinner-border spinner-border-sm text-primary mx-2" role="status"> <span class="visually-hidden">Loading...</span> </div>
                    <a class="btn btn-sm btn-light" href="{{route('Reports')}}" wire:navigate ><i class="fas fa-times text-danger"></i></a>
                </div>
                <div class="col-12 col-lg-10 col-xl-8 mx-auto border border-2 border-dark-subtle rounded-3 p-4 table-responsive" style="border-style:dashed !important;">
                <div id="report-content" style="font-size: 11px;">
                @if($balance_sheet_rows_grp)
                <div class="row mb-4 pb-4 text-black border-bottom border-black">
                    <div class="col">
                        <p class=" fw-bold m-0">{{$report_name}}</p>
                        <p class="m-0">{{$fundNames[$fund_name]}}</p>
                    </div>
                    <div class="col">
                        <p class="m-0">{{$current_period}}</p>
                        <p class="m-0">{{$compare_period}}</p>
                    </div>
                </div>
                @if($report_name == "Balance Sheet" || $report_name == "Income Statement")
                <table id="report_body" class="table table-sm table-borderless">
                    @php $total_current = 0;$total_compare = 0; @endphp
                    @foreach($balance_sheet_rows_grp as $accType=>$rows)
                    <thead class="border border-black">
                    <tr>
                        <th scope="col">{{$accType}}</th>
                        @if(!$compare_period)
                        <th scope="col">{{substr($current_period, strpos($current_period, ':') + 2)}}</th>
                        @else
                        <th scope="col">{{substr($current_period, strpos($current_period, ':') + 2)}}</th>
                        <th scope="col">{{substr($compare_period, strpos($current_period, ':') + 2)}}</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @php $subtotal_current = 0;$subtotal_compare = 0; @endphp
                    @foreach($rows as $row)
                    <tr>
                        <td>{{$row->COAName}}</td>
                        @if(!$compare_period)
                        <td>{{number_format($row->Balance_CurrentPeriod,2)}}</td>
                        @else
                        <td>{{number_format($row->Balance_CurrentPeriod,2)}}</td>
                        <td>{{number_format($row->Balance_ComparePeriod,2)}}</td>
                        @endif
                    </tr>
                    @php $subtotal_current += $row->Balance_CurrentPeriod; $compare_period ? $subtotal_compare += $row->Balance_ComparePeriod : ''; @endphp
                    @endforeach
                    <tr class="fw-bold">
                        <td><p>Subtotal</p></td>
                        @if(!$compare_period)
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_current,2)}}<span></td>
                        @else
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_current,2)}}<span></td>
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_compare,2)}}<span></td>
                        @endif
                    </tr>
                    </tbody>
                    @php $total_current += $subtotal_current; $compare_period ? $total_compare += $subtotal_compare : ''; @endphp
                    @endforeach
                    <tfoot>
                        <tr class="fw-bold">
                            <td><p>Total</p></td>
                            @if(!$compare_period)
                            <td><span style="border-bottom: 3px double;">{{number_format($total_current,2)}}<span></td>
                            @else
                            <td><span style="border-bottom: 3px double;">{{number_format($total_current,2)}}<span></td>
                            <td><span style="border-bottom: 3px double;">{{number_format($total_compare,2)}}<span></td>
                            @endif
                        </tr>
                    </tfoot>
                </table>
                @endif
                @if($report_name == "Trial Balance")
                <table id="report_body" class="table table-sm table-borderless">
                    @php $total_current_debit = 0;$total_current_credit = 0;$total_compare_debit = 0;$total_compare_credit = 0; @endphp
                    @foreach($balance_sheet_rows_grp as $accType=>$rows)
                    <thead class="border border-black">
                    <tr>
                        <th scope="col">{{$accType}}</th>
                        @if(!$compare_period)
                        <th scope="col" colspan="2" class="border-start border-end border-black text-center">{{substr($current_period, strpos($current_period, ':') + 2)}}</th>
                        @else
                        <th scope="col" colspan="2" class="border-start border-end border-black text-center">{{substr($current_period, strpos($current_period, ':') + 2)}}</th>
                        <th scope="col" colspan="2" class="border-start border-end border-black text-center">{{substr($compare_period, strpos($current_period, ':') + 2)}}</th>
                        @endif
                    </tr>
                    <tr>
                        <th scope="col"></th>
                        @if(!$compare_period)
                        <th scope="col" class="border-start border-black">Debit</th>
                        <th scope="col">Credit</th>
                        @else
                        <th scope="col" class="border-start border-black">Debit</th>
                        <th scope="col" class="border-end border-black">Credit</th>
                        <th scope="col">Debit</th>
                        <th scope="col">Credit</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @php $subtotal_current_debit = 0;$subtotal_current_credit = 0;$subtotal_compare_debit = 0;$subtotal_compare_credit = 0; @endphp
                    @foreach($rows as $row)
                    <tr>
                        <td>{{$row->COAName}}</td>
                        @if(!$compare_period)
                        <td>{{number_format($row->Debit_current,2)}}</td>
                        <td>{{number_format($row->Credit_current,2)}}</td>
                        @else
                        <td>{{number_format($row->Debit_current,2)}}</td>
                        <td>{{number_format($row->Credit_current,2)}}</td>
                        <td>{{number_format($row->Debit_compare,2)}}</td>
                        <td>{{number_format($row->Credit_compare,2)}}</td>
                        @endif
                    </tr>
                    @php $subtotal_current_debit += $row->Debit_current; $subtotal_current_credit += $row->Credit_current; $compare_period ? $subtotal_compare_debit += $row->Debit_compare : '';$compare_period ? $subtotal_compare_credit += $row->Credit_compare : ''; @endphp
                    @endforeach
                    <tr class="fw-bold">
                        <td><p>Subtotal</p></td>
                        @if(!$compare_period)
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_current_debit,2)}}<span></td>
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_current_credit,2)}}<span></td>
                        @else
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_current_debit,2)}}<span></td>
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_current_credit,2)}}<span></td>
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_compare_debit,2)}}<span></td>
                        <td><span style="border-bottom: 3px double;">{{number_format($subtotal_compare_credit,2)}}<span></td>
                        @endif
                    </tr>
                    </tbody>
                    @php $total_current_debit += $subtotal_current_debit; $total_current_credit += $subtotal_current_credit; $compare_period ? $total_compare_debit += $subtotal_compare_debit : ''; $compare_period ? $total_compare_credit += $subtotal_compare_credit : ''; @endphp
                    @endforeach
                    <tfoot>
                        <tr class="fw-bold">
                            <td><p>Total</p></td>
                            @if(!$compare_period)
                            <td><span style="border-bottom: 3px double;">{{number_format($total_current_debit,2)}}<span></td>
                            <td><span style="border-bottom: 3px double;">{{number_format($subtotal_current_credit,2)}}<span></td>
                            @else
                            <td><span style="border-bottom: 3px double;">{{number_format($total_current_debit,2)}}<span></td>
                            <td><span style="border-bottom: 3px double;">{{number_format($total_current_credit,2)}}<span></td>
                            <td><span style="border-bottom: 3px double;">{{number_format($total_compare_debit,2)}}<span></td>
                            <td><span style="border-bottom: 3px double;">{{number_format($total_compare_credit,2)}}<span></td>
                            @endif
                        </tr>
                    </tfoot>
                </table>
                @endif
                @if($report_name == "General Ledger")
                <table id="report_body" class="table table-sm table-borderless">
                    @php $total_debit = 0;$total_credit = 0; @endphp
                    @foreach($balance_sheet_rows_grp as $accType=>$rows)
                    <thead class="border border-black">
                    <tr>
                        <th scope="col">{{$accType}}</th>
                        <th scope="col">COA Name</th>
                        <th scope="col">Remarks</th>
                        <th scope="col">Voucher_Type</th>
                        <th scope="col">Voucher_No</th>
                        <th scope="col">Debit</th>
                        <th scope="col">Credit</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php $subtotal_debit = 0; $subtotal_credit =0; @endphp
                    @foreach($rows as $row)
                    <tr>
                        <td>{{date_format(date_create($row->TranDate),"d-m-y")}}</td>
                        <td class="px-1">{{$row->COAName}}</td>
                        <td class="px-1">{{$row->Remarks}}</td>
                        <td>{{$row->VoucherTypeName}}</td>
                        <td>{{$row->VoucherNo}}</td>
                        <td>{{number_format($row->Debit,2)}}</td>
                        <td>{{number_format($row->Credit,2)}}</td>
                    </tr>
                    @php $subtotal_debit += $row->Debit;$subtotal_credit += $row->Credit; @endphp
                    @endforeach
                    <tr class="fw-bold">
                        <td><p>Subtotal</p></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="px-1"><span style="border-bottom: 3px double;">{{number_format($subtotal_debit,2)}}</span></td>
                        <td class="px-1"><span style="border-bottom: 3px double;">{{number_format($subtotal_credit,2)}}</span></td>
                    </tr>
                    </tbody>
                    @php $total_debit += $subtotal_debit;$total_credit += $subtotal_credit; @endphp
                    @endforeach
                    <tfoot>
                        <tr class="fw-bold">
                            <td><p>Total</p></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="px-1"><span style="border-bottom: 3px double;">{{number_format($total_debit,2)}}</span></td>
                            <td class="px-1"><span style="border-bottom: 3px double;">{{number_format($total_credit,2)}}</span></td>
                        </tr>
                    </tfoot>
                </table>
                @endif
                @endif
                </div>
                </div>
            </div>
        </div>
    </div>
</div>