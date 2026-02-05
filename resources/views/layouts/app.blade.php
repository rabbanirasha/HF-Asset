<!DOCTYPE html>
<html data-bs-theme="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="description" content="Financial Asset Management Software">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - {{$title}}</title>
    @vite('resources/js/app.js')
    @livewireStyles
    @livewireScripts
</head>

<body id="page-top">
    <div id="wrapper">
        <nav class="navbar justify-content-center align-items-start sidebar sidebar-dark accordion bg-primary navbar-dark shadow-lg" id="nav1">
            <div class="container-fluid d-flex flex-column p-0">
                <div class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0">
                    <a href="{{route('index')}}"><div class="bg-white p-1 m-1"><img src="{{asset('img/HFAML%20Logo_short.png')}}" width="32"></div></a>
                    <a class="text-decoration-none text-light" href="{{route('index')}}"><div class="sidebar-brand-text mx-3"><span>HF Asset</span></div></a>
                    <div class="text-center d-md-inline"><button class="btn rounded-circle border-0" id="sidebarToggle" type="button" style="margin: 0px;"></button></div>
                </div>
                <hr class="sidebar-divider my-0">
                <ul class="navbar-nav text-light d-inline-flex justify-content-center align-items-center align-self-start" id="accordionSidebar">
                    @foreach($route_results_rootlevel as $item)
                    <li class="nav-item"><a wire:navigate class="nav-link {{Request::url()==url($item->MenuURL) ? 'active':''}}" href="{{url($item->MenuURL)}}"><i class="fas fa-tachometer-alt"></i><span>{{$item->Title}}</span></a></li>
                    @endforeach
                    <li class="nav-item"><a wire:navigate class="nav-link"><i class="fas fa-angle-down text-light"></i><span class=" border-2 border-bottom text-light fw-bold">Corporate Actions</span></a>
                    <ul class="m-0 p-0">
                        @foreach($route_results_corpactions as $item)
                        <li class="list-unstyled"><a wire:navigate class="nav-link {{Request::url()==url($item->MenuURL) ? 'active':''}}" href="{{url($item->MenuURL)}}"><i class="fas fa-tachometer-alt"></i><span>{{$item->Title}}</span></a></li>
                        @endforeach
                    </ul>
                    <li class="nav-item"><a wire:navigate class="nav-link"><i class="fas fa-angle-down text-light"></i><span class="border-2 border-bottom text-light fw-bold">Payment</span></a>
                    <ul class="m-0 p-0">
                        @foreach($route_results_payment as $item)
                        <li class="list-unstyled"><a wire:navigate class="nav-link {{Request::url()==url($item->MenuURL) ? 'active':''}}" href="{{url($item->MenuURL)}}"><i class="fas fa-tachometer-alt"></i><span>{{$item->Title}}</span></a></li>
                        @endforeach
                    </ul>
                </ul>
            </div>
        </nav>
        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-expand shadow bg-light mb-4 topbar">
                    <div class="container-fluid"><button class="btn btn-link d-md-none rounded-circle me-3" id="sidebarToggleTop" type="button"><i class="fas fa-bars"></i></button>
                        <form class="d-none d-sm-inline-block me-auto ms-md-3 my-2 my-md-0 mw-100 navbar-search">
                            <div class="input-group"><input class="form-control border-1 small bg-white" type="text" placeholder="Search for ..."><button class="btn btn-primary py-0" type="button"><i class="fas fa-search"></i></button></div>
                        </form>
                        <ul class="navbar-nav flex-nowrap ms-auto">
                            <li class="nav-item dropdown d-sm-none no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><i class="fas fa-search"></i></a>
                                <div class="dropdown-menu dropdown-menu-end p-3 animated--grow-in" aria-labelledby="searchDropdown">
                                    <form class="me-auto navbar-search w-100">
                                        <div class="input-group"><input class="bg-light border-0 form-control small" type="text" placeholder="Search for ..."><button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button></div>
                                    </form>
                                </div>
                            </li>
                            <li class="nav-item my-auto">
                                <div class="d-inline-flex"><a class="nav-link" href="index.html"><span class="d-none d-lg-inline me-2 small text-dark">Shortcut1</span></a><a class="nav-link" href="index.html"><span class="d-none d-lg-inline me-2 small text-dark">Shortcut2</span></a><a class="nav-link" href="index.html"><span class="d-none d-lg-inline me-2 small text-dark">Shortcut3</span></a><a class="nav-link" href="index.html"><span class="d-none d-lg-inline me-2 small text-dark">Shortcut4</span></a><a class="nav-link" href="index.html"><span class="d-none d-lg-inline me-2 small text-dark">Shortcut5</span></a></div>
                            </li>
                            <div class="d-none d-sm-block topbar-divider"></div>
                            <li class="nav-item dropdown no-arrow mx-1">
                                <div class="nav-item dropdown no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><span class="badge bg-danger badge-counter">3+</span><i class="typcn typcn-bell fs-4 fa-fw"></i></a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-list animated--grow-in">
                                        <h6 class="dropdown-header">alerts center</h6>
                                        <a class="dropdown-item d-flex align-items-center" href="#">
                                            <div class="me-3"> <div class="bg-primary icon-circle"><i class="fas fa-file-alt text-white"></i></div> </div>
                                            <div>
                                                <span class="small text-gray-500">December 12, 2019</span>
                                                <p>This is a notification</p>
                                            </div>
                                        </a>
                                        <a class="dropdown-item d-flex align-items-center" href="#">
                                            <div class="me-3">
                                                <div class="bg-success icon-circle"><i class="fas fa-donate text-white"></i></div>
                                            </div>
                                            <div><span class="small text-gray-500">December 7, 2019</span>
                                                <p>$290.29 has been deposited into your account!</p>
                                            </div>
                                        </a>
                                        <a class="dropdown-item d-flex align-items-center" href="#">
                                            <div class="me-3">
                                                <div class="bg-warning icon-circle"><i class="fas fa-exclamation-triangle text-white"></i></div>
                                            </div>
                                            <div><span class="small text-gray-500">December 2, 2019</span>
                                                <p>Spending Alert: We've noticed unusually high spending for your account.</p>
                                            </div>
                                        </a>
                                        <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item dropdown no-arrow mx-1">
                                <div class="nav-item dropdown no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><span class="badge bg-danger badge-counter">7</span><i class="typcn typcn-mail fs-4 fa-fw"></i></a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-list animated--grow-in">
                                        <h6 class="dropdown-header">alerts center</h6><a class="dropdown-item d-flex align-items-center" href="#">
                                            <div class="dropdown-list-image me-3"><img class="rounded-circle" src="assets/img/avatars/avatar4.jpeg">
                                                <div class="bg-success status-indicator"></div>
                                            </div>
                                            <div class="fw-bold">
                                                <div class="text-truncate"><span>Hi there! I am wondering if you can help me with a problem I've been having.</span></div>
                                                <p class="small text-gray-500 mb-0">Emily Fowler - 58m</p>
                                            </div>
                                        </a><a class="dropdown-item d-flex align-items-center" href="#">
                                            <div class="dropdown-list-image me-3"><img class="rounded-circle" src="assets/img/avatars/avatar2.jpeg">
                                                <div class="status-indicator"></div>
                                            </div>
                                            <div class="fw-bold">
                                                <div class="text-truncate"><span>I have the photos that you ordered last month!</span></div>
                                                <p class="small text-gray-500 mb-0">Jae Chun - 1d</p>
                                            </div>
                                        </a><a class="dropdown-item d-flex align-items-center" href="#">
                                            <div class="dropdown-list-image me-3"><img class="rounded-circle" src="assets/img/avatars/avatar3.jpeg">
                                                <div class="bg-warning status-indicator"></div>
                                            </div>
                                            <div class="fw-bold">
                                                <div class="text-truncate"><span>Last month's report looks great, I am very happy with the progress so far, keep up the good work!</span></div>
                                                <p class="small text-gray-500 mb-0">Morgan Alvarez - 2d</p>
                                            </div>
                                        </a><a class="dropdown-item d-flex align-items-center" href="#">
                                            <div class="dropdown-list-image me-3"><img class="rounded-circle" src="assets/img/avatars/avatar5.jpeg">
                                                <div class="bg-success status-indicator"></div>
                                            </div>
                                            <div class="fw-bold">
                                                <div class="text-truncate"><span>Am I a good boy? The reason I ask is because someone told me that people say this to all dogs, even if they aren't good...</span></div>
                                                <p class="small text-gray-500 mb-0">Chicken the Dog · 2w</p>
                                            </div>
                                        </a><a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                                    </div>
                                </div>
                                <div class="shadow dropdown-list dropdown-menu dropdown-menu-end" aria-labelledby="alertsDropdown"></div>
                            </li>
                            <div class="d-none d-sm-block topbar-divider"></div>
                            <li class="nav-item dropdown no-arrow">
                                <div class="nav-item dropdown no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><span class="d-none d-lg-inline me-2 text-gray-600 small">Valerie Luna</span><img class="border rounded-circle img-profile" src="{{asset('img/avatars/avatar1.jpeg')}}"></a>
                                    <div class="dropdown-menu shadow dropdown-menu-end animated--grow-in"><a class="dropdown-item" href="{{route('index')}}"><i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Profile</a><a class="dropdown-item" href="#"><i class="fas fa-cogs fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Settings</a><a class="dropdown-item" href="#"><i class="fas fa-list fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Activity log</a>
                                        <div class="dropdown-divider"></div><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Logout</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>

                <main>
                    <div class="container-fluid" x-data="{ loaded: false }" x-init="loaded = true">
                        <template x-if="!loaded">
                            <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </template>
                        <template x-if="loaded">
                            <div>
                                {{ $slot }}
                            </div>
                        </template>
                    </div>
                </main>
            </div>
            <footer class="bg-white sticky-footer">
                <div class="container my-auto">
                    <div class="text-center my-auto copyright"><span>Copyright © HF Asset Manager 2024</span></div>
                </div>
            </footer>
        </div>
    </div>
    <livewire:modal/>
</body>
</html>