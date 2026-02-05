@php
    $chartData = [
        'type' => 'line',
        'data' => [
            'labels' => $dataset_x,
            'datasets' => [
                [
                'label' => 'Amount',
                'fill' => true,
                'data' => $dataset_y,
                'backgroundColor' => 'rgba(78, 115, 223, 0.05)',
                'borderColor' => 'rgba(78, 115, 223, 1)',
                ],
            ],
        ],
        'options' => [
            'maintainAspectRatio' => false,
            'legend' => [
                'display' => false,
                'labels' => ['fontStyle' => 'normal'],
            ],
            'scales' => [
                'xAxes' => [[
                    'gridLines' => [
                        'color' => 'rgb(234, 236, 244)',
                        'drawBorder' => false,
                    ],
                    'ticks' => [
                        'fontColor' => '#858796',
                        'padding' => 20,
                    ],
                ]],
                'yAxes' => [[
                    'gridLines' => [
                        'color' => 'rgb(234, 236, 244)',
                        'drawBorder' => false,
                    ],
                    'ticks' => [
                        'fontColor' => '#858796',
                        'padding' => 20,
                    ],
                ]],
            ],
        ],
    ];
@endphp

<div class="col">
    <div class="card shadow mb-2">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="text-primary fw-bold m-0 mx-auto">{{$chart_title}}</h6>
            <div class="dropdown no-arrow"><button class="btn btn-link btn-sm dropdown-toggle" aria-expanded="false" data-bs-toggle="dropdown" type="button"><i class="fas fa-ellipsis-v text-gray-400"></i></button>
                <div class="dropdown-menu shadow dropdown-menu-end animated--fade-in">
                    <p class="text-center dropdown-header">dropdown header:</p><a class="dropdown-item" href="#">&nbsp;Action</a><a class="dropdown-item" href="#">&nbsp;Another action</a>
                    <div class="dropdown-divider"></div><a class="dropdown-item" href="#">&nbsp;Something else here</a>
                </div>
            </div>
        </div>
        <div class="card-body">                    
            <div class="chart-area"><canvas data-bss-chart='@json($chartData)'></canvas></div>
        </div>
    </div>
    <div class="card text-white bg-light shadow mb-4 flex-row">
        <div class="card-body text-black">
            <p class="m-0 text-black fw-bolder">Min</p>
            <p class="m-0 text-black">{{number_format($dataset_y->min(),2)}}</p>
        </div>
        <div class="card-body text-black">
            <p class="m-0 text-black fw-bolder">Max</p>
            <p class="m-0 text-black">{{number_format($dataset_y->max(),2)}}</p>
        </div>
        <div class="card-body text-black">
            <p class="m-0 text-black fw-bolder">Avg</p>
            <p class="m-0 text-black">{{number_format($dataset_y->avg(),2)}}</p>
        </div>
    </div>
</div>