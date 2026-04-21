@extends('layouts.index')
@section('main')
<div class="main-content">
    <div class="row">
        <style>
            .notif-danger-project {
                animation-name: col;
                animation-duration: 2s;
                background: #ef7575;
                animation-iteration-count: infinite;
            }

            .danger-project {
                border: 1px solid #ef7575 !important;
                animation-name: bord-pop;
                animation-duration: 2s;
                animation-iteration-count: infinite;

                border-radius: 20px;
                box-shadow: 0px 0px 50px rgba(42, 89, 152, 0.15);
                padding-top: 21px !important;
                padding-left: 17px !important;
                padding-bottom: 20px !important;
                margin-bottom: 0;
            }

            @keyframes bord-pop {

                0% {
                    -webkit-transform: scale(0.3);
                    transform: scale(0.3);
                    opacity: 0;
                }

                50% {
                    opacity: 0.1;
                }

                70% {
                    opacity: 0.09;
                }

            }

            @keyframes col {
                0% {
                    transform: scale(1) translate(0, 0);
                }

                10% {
                    transform: scale(1.1) translate(0, 0);
                }

                75% {
                    transform: scale(1) translate(0, 0);
                }

                100% {
                    transform: scale(1) translate(0, 0);
                }
            }
        </style>
        <!-- untuk call style notif-danger-project -->
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="box-header">
                        <div class="me-auto">
                            <h4 class="card-title mb-6">Overview All Project</h4>
                            <p class="mb-0 fs-14 mt-9 ">All project runing in this years</p>
                        </div>
                    </div>
                    <div class="box card-box mb-20">
                        <div class="icon-box bg-color-2">
                            <div class="icon bg-icon-2">
                                <i class='bx bx-dollar'></i>
                            </div>
                            <div class="content click-c">
                                <h5 class="title-box fs-25 mt-2">Total Revenue </h5>
                                <div class="themesflat-counter fs-20 font-wb color-2">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 15.000.000</span>
                                </div>
                            </div>
                        </div>
                        <div class="icon-box bg-color-13">
                            <div class="icon bg-icon-13">
                                <i class='bx bx-dollar color-white'></i>
                            </div>
                            <div class="content click-c color 13">
                                <h5 class="title-box fs-25 mt-2">Total Cost</h5>
                                <div class="themesflat-counter fs-20s font-wb color-9">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 15.000.000</span>
                                </div>
                            </div>
                        </div>
                        <div class="icon-box bg-color-11">
                            <div class="icon bg-icon-11">
                                <i class='bx bx-dollar color-white'></i>
                            </div>
                            <div class="content click-c color-11">
                                <h5 class="title-box fs-25 mt-2">% Profit</h5>
                                <div class="themesflat-counter fs-20 font-wb color-11">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">33.46 %</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Chart Dashboard -->
        <div class="row align-item-center">
            <div class="col-8 col-xl-8 col-md-8 col-sm-12">
                <div class="row">
                    <div class="col-3 col-xl-4 col-md-4 col-sm-12">
                        <div class="row">
                            <div class="col-12">
                                <div class="me-auto mb-5">
                                    <h3 class="mb-2 text-muted">Revenue Vs Real</h3>
                                </div>
                            </div>
                            <div class="col-12 mt-5 mt-5">
                                <div class="me-auto d-flex align-items-center justify-content-between">
                                    <h1 class="mb-2 text-muted ft-16">Rp</h1>
                                    <h1 class="mb-6">4,080</h1>
                                    <h5 class="text-muted ft-16 p-5">Plan <br>Revenue</h5>
                                </div>
                            </div>
                            <div class="col-12 mt-5 mt-5">
                                <div class="me-auto d-flex align-items-center justify-content-between">
                                    <h1 class="mb-2 text-muted ft-16">Rp</h1>
                                    <h1 class="mb-6">1,360</h1>
                                    <h5 class="text-muted ft-16 p-5">Target <br>Revenue</h5>
                                </div>
                            </div>
                            <div class="col-12 mt-5 mt-5 p-3" style="justify-content: flex-end;">
                                <div class="me-auto d-flex align-items-center justify-content-between">
                                    <h1 class="mb-2 text-muted ft-16"><i class='bx bxs-bar-chart-square'></i></h1>
                                    <h1 class="mb-6">33%</h1>
                                    <h5 class="text-muted ft-16">Target <br> Achievement</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-9 col-xl-8 col-md-8 col-sm-12">
                        <div class="f-height">
                            <div class="box-header d-flex justify-content-between mb-wrap">
                                <br>
                            </div>
                            <div class="box-body pt-20">
                                <div id="chartIncome" class="bar-chart"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-12 col-md-12 col-sm-12">
                        <div class="box f-height">
                            <div class="box-header d-flex justify-content-between mb-wrap">
                                <h3 class="mt-9 ml-5">Project Management</h3>
                            </div>
                            <div class="box-body pt-20">
                                <div id="chartBisniss"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="row">
                    <div class="col-12">
                        <div class="box box-manage">
                            <div class="box-body d-flex pd-7 pb-0">
                                <div class="me-auto w-55">
                                    <h5 class="card-title text-white fs-30 font-w500 mt-4">Total Project</h5>
                                    <p class="mb-0 text-o7 fs-18 font-w500 pb-11">Etiam facilisis ligula nec velit posuere egestas. Nunc dictum</p>
                                </div>
                                <div class="btn-now">
                                    <h1 class="card-title text-white fs-38 font-w500 mt-4">10</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-12 col-md-12 col-sm-12">
                        <div class="box">
                            <div class="box-header d-flex justify-content-between mb-wrap">
                                <h3 class="mt-9 ml-5">Project Payment</h3>
                            </div>
                            <div class="box-body center">
                                <div id="chartprofitPGN"></div>
                                <h5 class="fs-20 mb-0 mt-20 font-w500 color-text mt-28">On Progress<span class="text-primary font-w600 pl-8">10% </span></h5>
                                <h5 class="fs-22 mt-18 mb-10 font-wb">Workload Dashboard For PGN Mas</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-8 col-xl-8 col-md-8 col-sm-12">
                <div class="chart-box">
                    <div id="chartIncome" class="bar-chart"></div>
                </div>
            </div> -->
            <!-- <div class="col-md-4">
                <div class="chart-box">
                    <div id=""></div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="chart-box">
                    <div id="chartBar2"></div>
                </div>
            </div> -->
        </div>
        <!-- End Chart Dashboard -->
    </div>

</div>
@endsection