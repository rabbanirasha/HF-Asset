<x-app-layout>
<x-slot:title>Dashboard</x-slot:title>      
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0"><strong>Dashboard</strong></h3>
        <div class="ms-5">
            <a class="btn btn-primary d-inline-block" role="button" href="#"><i class="fas fa-upload fa-sm text-w-100"></i><strong>&nbsp;TRADE DATA</strong></a>
            <a class="btn btn-primary d-inline-block" role="button" href="{{ route('sharelimit', ['date' => now()->format('Y-m-d')]) }}"><i class="fas fa-download fa-sm text-w-100"></i><strong>&nbsp;SHARE LIMIT</strong></a>
            <a class="btn btn-warning bg-orange d-inline-block" role="button" href="{{route('Reports')}}"><i class="fas fa-share-square fa-sm text-w-100"></i><strong>&nbsp;REPORTS</strong></a>
        </div>
    </div>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6">
        <div class="col mb-4">
            <div class="card shadow-sm border-left-primary py-2 h-100">
                <div class="card-body text-primary">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <p class="m-0 text-primary fw-bolder">Total Mutual Funds</p>
                            <h2 class="m-0 text-black">{{$number_of_mf}}</h2>
                        </div>
                        <div class="col-auto"><i class="fas fa-calendar fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col mb-4">
            <div class="card shadow-sm border-left-success py-2 h-100">
                <div class="card-body text-success">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <p class="m-0 text-success fw-bolder">Total Investors</p>
                            <h2 class="m-0 text-black">{{$number_of_investors}}</h2>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col mb-4">
            <div class="card shadow-sm border-left-info py-2 h-100">
                <div class="card-body text-info">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <p class="m-0 text-info fw-bolder">Total Unit Sales (৳)</p>
                            <h2 class="m-0 text-black" title="{{ number_format($total_of_unit_sales, 2) }}">{{shortenNumber($total_of_unit_sales)}}</h2>
                        </div>
                        <div class="col-auto"><i class="fas fa-money-bill-wave fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col mb-4">
            <div class="card shadow-sm border-left-warning py-2 h-100">
                <div class="card-body text-warning">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <p class="m-0 text-warning fw-bolder">Running FDRs</p>
                            <h2 class="m-0 text-black">{{$number_of_fdr->No.'/'.$number_of_fdr->No + $number_of_fdr->Yes}}</h2>
                        </div>
                        <div class="col-auto"><i class="fas fa-landmark fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col mb-4">
            <div class="card shadow-sm border-left-secondary py-2 h-100">
                <div class="card-body text-secondary">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <p class="m-0 text-secondary fw-bolder">Stocks in Portfolio</p>
                            <h2 class="m-0 text-black">{{$number_of_stocks->Stocks}}<span class="fs-5">{{' 🔺'.$number_of_stocks->Positive.'🔻'.$number_of_stocks->Negative}}</span></h2>
                        </div>
                        <div class="col-auto"><i class="fas fa-chart-line fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col mb-4">
            <div class="card shadow-sm border-left-danger py-2 h-100">
                <div class="card-body text-danger">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <p class="m-0 text-danger fw-bolder">Redemption Rate</p>
                            <h2 class="m-0 text-black" title="{{'Total Units Redeemed: '.round($total_units_redeemed, 2).', Total Units Sold: '.round($total_units_sold, 2)}}">{{round(($total_units_redeemed*100)/$total_units_sold,2)}}%</h2>
                        </div>
                        <div class="col-auto"><i class="fas fa-reply fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start: Chart -->
    <div class="row row-cols-lg-2 row-cols-xl-3">
        <livewire:chart chart_title="Net Asset Value (HFUF)" :dataset_x="$graph_nav->pluck('Date_rec')" :dataset_y="$graph_nav->pluck('NAV')" />
        <livewire:chart chart_title="Sales" :dataset_x="$graph_sales->pluck('sale_year')" :dataset_y="$graph_sales->pluck('sale_total')" />        
        <livewire:chart chart_title="Investors" :dataset_x="$graph_investor->pluck('RegistrationYear')" :dataset_y="$graph_investor->pluck('RegistrationCount')" />
    </div>
    <!-- End: Chart -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3">
                    <h6 class="text-primary fw-bold m-0">Investment Details (Dummy)</h6>
                </div>
                <div class="card-body">
                    <h4 class="small fw-bold">Money Market<span class="badge text-bg-danger float-end ms-2">20%</span><span class="float-end text-danger">৳20,000,000</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-danger" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%;"><span class="visually-hidden">20%</span></div>
                    </div>
                    <h4 class="small fw-bold">Stocks<span class="badge text-bg-warning float-end ms-2">40%</span><span class="float-end text-warning">৳40,000,000</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-warning" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%;"><span class="visually-hidden">40%</span></div>
                    </div>
                    <h4 class="small fw-bold">Bonds<span class="badge text-bg-primary float-end ms-2">60%</span><span class="float-end text-primary">৳60,000,000</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-primary" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;"><span class="visually-hidden">60%</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm mb-4">
                <div class="card-header py-3">
                    <h6 class="text-primary fw-bold m-0">Todo List</h6>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <div class="row g-0 align-items-center">
                            <div class="col me-2">
                                <h6 class="mb-0"><strong>Lunch meeting</strong></h6><span class="text-xs">10:30 AM</span>
                            </div>
                            <div class="col-auto">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="formCheck-1"><label class="form-check-label" for="formCheck-1"></label></div>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row g-0 align-items-center">
                            <div class="col me-2">
                                <h6 class="mb-0"><strong>Lunch meeting</strong></h6><span class="text-xs">11:30 AM</span>
                            </div>
                            <div class="col-auto">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="formCheck-2"><label class="form-check-label" for="formCheck-2"></label></div>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row g-0 align-items-center">
                            <div class="col me-2">
                                <h6 class="mb-0"><strong>Lunch meeting</strong></h6><span class="text-xs">12:30 AM</span>
                            </div>
                            <div class="col-auto">
                                <div class="form-check"><input class="form-check-input" type="checkbox" id="formCheck-3"><label class="form-check-label" for="formCheck-3"></label></div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-dark mb-0"><strong>Wizard</strong></h3>
    </div>
    <div class="row row-cols-1 row-cols-md-2">
        <div class="col">
            <div class="card shadow-sm-sm mb-4">
                <div class="card-header py-3">
                    <h6 class="text-primary fw-bold m-0">Generate Docs</h6>
                </div>                
                <form class="row row-cols-4 g-3 align-items-center mx-auto p-2 border-bottom" method="GET" action="/download/nav_letter_preview" target="_blank">
                    <div class="col-12"> <h6 class="mb-0"><strong>NAV Letter</strong></h6></div>
                    <div class="col">
                        <div class="input-group">
                        <input type="text" class="form-control" id="fund_code" name="fund_code" placeholder="Fund Code" required>
                        </div>
                    </div>                                     
                    <div class="col">
                        <div class="input-group">
                        <input type="text" class="form-control" id="letter_no" name="letter_no" placeholder="Letter No.">
                        </div>
                    </div>                   
                    <div class="col">
                        <div class="input-group">
                        <input type="text" class="form-control" id="nav_date" name="nav_date" placeholder="NAV Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group">
                        <input type="text" class="form-control" id="effect_date" name="effect_date" placeholder="Effective Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>
                    </div>
                    <div class="col-12 form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="inactive_redemption" name="inactive_redemption" value="yes">
                        <label class="form-check-label" for="inactive_redemption">Inactive Redemption/Repurchase</label>
                    </div>                                                
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">Show</button>
                    </div>
                </form>
                <form class="row row-cols-3 g-3 align-items-center mx-auto p-2 border-bottom" method="GET" action="/download/inv_cert_preview" target="_blank">
                    <div class="col-12"> <h6 class="mb-0"><strong>Investor Certificate</strong></h6></div>               
                    <div class="col">
                        <div class="input-group">
                        <input type="text" class="form-control" id="icode" name="icode" placeholder="Investor Code" required>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group">
                        <input type="text" class="form-control" id="start" name="start" placeholder="From Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group">
                        <input type="text" class="form-control" id="end" name="end" placeholder="To Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>
                    </div>                                
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">Show</button>
                    </div>
                </form>                           
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm-sm mb-4">
                <div class="card-header py-3">
                    <h6 class="text-primary fw-bold m-0">Other utlility</h6>
                </div>                                          
            </div>
        </div>                
    </div>
        
</x-app-layout>