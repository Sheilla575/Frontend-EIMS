@extends('layouts.index')
@section('main')
<div class="main-content project">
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
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div class="box-header">
                        <div class="me-auto">
                            <h2 class="card-title mb-6">2026</h2>
                            <h1 class="mb-0 fs-28 mt-9 ">Year to date Revenue</h1>
                        </div>
                    </div>
                    <div class="box card-box mb-20">
                        <div class="icon-box bg-color-12" style="height: 120px;">
                            <div class=" icon bg-icon-12">
                                <i class='bx bx-dollar'></i>
                            </div>
                            <div class="content click-c">
                                <h5 class="title-box fs-25 mt-2">Planned Revenue</h5>
                                <div class="themesflat-counter fs-24 font-wb color-12">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 923.000.417.654 (Exd PPN)</span>
                                </div>
                            </div>
                        </div>
                        <div class="icon-box bg-color-13" style="height: 120px;">
                            <div class="icon bg-icon-13">
                                <i class='bx bx-dollar color-white'></i>
                            </div>
                            <div class="content click-c color 13">
                                <h5 class="title-box fs-25 mt-2">HPP</h5>
                                <div class="themesflat-counter fs-24 font-wb color-9">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 566.090.161</span>
                                </div>
                            </div>
                        </div>
                        <div class="icon-box bg-color-11" style="height: 120px;">
                            <div class="icon bg-icon-11">
                                <i class='bx bx-dollar color-white'></i>
                            </div>
                            <div class="content click-c color-11">
                                <h5 class="title-box fs-25 mt-2">Gross Margin</h5>
                                <div class="themesflat-counter fs-24 font-wb color-11">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 15.000.000</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box card-box mb-20">
                        <div class="icon-box bg-color-12" style="height: 120px;">
                            <div class=" icon bg-icon-12">
                                <i class='bx bx-dollar'></i>
                            </div>
                            <div class="content click-c">
                                <h5 class="title-box fs-25 mt-2">Actual Revenue</h5>
                                <div class="themesflat-counter fs-24 font-wb color-12">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 923.000.417.654 (Exd PPN)</span>
                                </div>
                            </div>
                        </div>
                        <div class="icon-box bg-color-13" style="height: 120px;">
                            <div class="icon bg-icon-13">
                                <i class='bx bx-dollar color-white'></i>
                            </div>
                            <div class="content click-c color 13">
                                <h5 class="title-box fs-25 mt-2">HPP</h5>
                                <div class="themesflat-counter fs-24 font-wb color-9">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 566.090.161</span>
                                </div>
                            </div>
                        </div>
                        <div class="icon-box bg-color-11" style="height: 120px;">
                            <div class="icon bg-icon-11">
                                <i class='bx bx-dollar color-white'></i>
                            </div>
                            <div class="content click-c color-11">
                                <h5 class="title-box fs-25 mt-2">Gross Margin</h5>
                                <div class="themesflat-counter fs-24 font-wb color-11">
                                    <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 15.000.000</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Chart Dashboard -->
        <div class="row align-item-center">
            <div class="col-4 col-xl-4 col-md-4 col-sm-12">
                <div class="me-auto mb-5">
                    <h3 class="mb-2 text-muted">Target BAP</h3>
                    <h1 class="card-title mb-6">Rp 234.456.122</h1>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum aperiam veniam
                        cupiditate sequi magni maiores consequuntur quasi
                    </p>
                </div>
                <div class="row p-3 mb-5">
                    <div class="col-6 col-xl-6 col-md-6 col-sm-12">
                        <div class="">
                            <h4 class="mb-2 text-muted ft-16">Actual BAP</h4>
                            <h3 class="card-title mb-6">Rp 234.456.122</h3>
                        </div>
                    </div>
                    <div class="col-6 col-xl-6 col-md-6 col-sm-12">
                        <div class="">
                            <h4 class="mb-2 text-muted ft-16">GAP BAP</h4>
                            <h3 class="card-title mb-6">Rp 234.456.122</h3>
                        </div>
                    </div>
                </div>
                <!-- <div class="row p-3 mb-5 mt-5">
                    <h3>Total Project</h3>
                    <div class="col-6 col-xl-6 col-md-6 col-sm-12">
                        <div class="">
                            <h4 class="mb-2 text-muted ft-16">Ongoing</h4>
                            <h1 class="card-title mb-6">22</h1>
                        </div>
                    </div>
                    <div class="col-6 col-xl-6 col-md-6 col-sm-12">
                        <div class="">
                            <h4 class="mb-2 text-muted ft-16">Completed</h4>
                            <h1 class="card-title mb-6">12</h1>
                        </div>
                    </div>
                </div> -->
            </div>
            <div class="col-8 col-xl-8 col-md-8 col-sm-12">
                <div class="chart-box">
                    <div id="chartdashboard" class="bar-chart"></div>
                </div>
            </div>
            <div class="col-12 col-xl-12 col-md-12 col-sm-12">
                <div class=" f-height">
                    <div class="box-header d-flex justify-content-between mb-wrap">
                        <h3 class="mt-9 ml-5">Gross Margin</h3>
                    </div>
                    <div class="box-body pt-20">
                        <div id="chartIncome"></div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-8 col-xl-12 col-md-12 col-sm-12">
                <div class=" f-height">
                    <div class="box-header d-flex justify-content-between mb-wrap">
                        <h3 class="mt-9 ml-5">Grafik EVM(Earned Value Method)</h3>
                    </div>
                    <div class="box-body pt-20">
                        <div id="chartBar2"></div>
                    </div>
                </div>
            </div> -->
        </div>
        <!-- End Chart Dashboard -->
    </div>
    <!-- Man-hours Project -->
    <div class="row" style="display: none;">
        <div class="box-header pt-0 pl-0 ms-0 mb-4 mt-4 border-bottom-0 responsive-header">
            <h4 class="box-title fs-22">Man-hours Project</h4>
        </div>
        <div class="row">
            <div class="col-3 col-xl-3 col-md-3 col-sm-12">
                <div class="box left-dot">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-12 mb-10">
                                <div class="mt-0 text-start"> <a href="#" class="box-title mb-0 mt-1 mb-3 font-w600 fs-18">Total Plan Man-hours</a>
                                    <p class="fs-14 font-w500 text-muted mb-6">Total Plan This Years</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <div class="d-flex align-items-center">
                            <div class="d-flex mb-3 mb-md-0">
                                <h4 class="numb fs-30 font-wb">123.000</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-3 col-xl-3 col-md-3 col-sm-12">
                <div class="box left-dot">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-12 mb-10">
                                <div class="mt-0 text-start"> <a href="#" class="box-title mb-0 mt-1 mb-3 font-w600 fs-18">Total Available Man-hours</a>
                                    <p class="fs-14 font-w500 text-muted mb-6">Available Man-hrs For this Month <span class="text-primary fs-18"> 7.230</span> </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <div class="d-flex align-items-center">
                            <div class="d-flex mb-3 mb-md-0">
                                <h4 class="numb fs-30 font-wb">125.600</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-3 col-xl-3 col-md-3 col-sm-12">
                <div class="box left-dot">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-12 mb-10">
                                <div class="mt-0 text-start"> <a href="#" class="box-title mb-0 mt-1 mb-3 font-w600 fs-18">Cum Actual Man-hours</a>
                                    <p class="fs-14 font-w500 text-muted mb-6">cumulative all project</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <div class="d-flex align-items-center">
                            <div class="d-flex mb-3 mb-md-0">
                                <h4 class="numb fs-30 font-wb">123.000</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-3 col-xl-3 col-md-3 col-sm-12">
                <div class="box left-dot">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-12 mb-10">
                                <div class="mt-0 text-start"> <a href="#" class="box-title mb-0 mt-1 mb-3 font-w600 fs-18">Total Gap Man-hours</a>
                                    <p class="fs-14 font-w500 text-muted mb-6">Total Available Man-hours - Cum Actual Man-hours =</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <div class="d-flex align-items-center">
                            <div class="d-flex mb-3 mb-md-0">
                                <h4 class="numb fs-30 font-wb">123.000</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Man-hours Project -->
    <!-- Progress Detail Project -->
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header">
                    <div class="me-auto">
                        <h4 class="card-title mb-6">Progress Detail Project</h4>
                        <p class="mb-0 fs-14 mt-9 ">Lorem ipsum dolor sit amet</p>
                    </div>
                </div>
                <!-- Progress Project -->
                <div class="box-body pt-20">
                    <div class="themesflat-carousel-box data-effect has-bullets bullet-circle bullet24 clearfix" data-gap="30" data-column="4" data-column2="2" data-column3="1" data-auto="true">
                        <div class="owl-carousel owl-theme">
                            <style>
                                @keyframes spinner-border {
                                    to {
                                        transform: rotate(360deg);
                                    }
                                }

                                .spinner-border {
                                    display: inline-block;
                                    width: 2rem;
                                    height: 2rem;
                                    vertical-align: text-bottom;
                                    border: 0.25em solid currentColor;
                                    border-right-color: transparent;
                                    border-radius: 50%;
                                    animation: spinner-border .75s linear infinite;
                                }

                                .spinner-border-sm {
                                    width: 1rem;
                                    height: 1rem;
                                    border-width: 0.2em;
                                }

                                @keyframes spinner-grow {
                                    0% {
                                        transform: scale(0);
                                    }

                                    50% {
                                        opacity: 1;
                                        transform: none;
                                    }
                                }

                                .spinner-grow {
                                    display: inline-block;
                                    width: 2rem;
                                    height: 2rem;
                                    vertical-align: text-bottom;
                                    background-color: currentColor;
                                    border-radius: 50%;
                                    opacity: 0;
                                    animation: spinner-grow .75s linear infinite;
                                }

                                .spinner-grow-sm {
                                    width: 1rem;
                                    height: 1rem;
                                }
                            </style>
                        </div>
                        <!-- /.owl-carousel -->
                    </div>
                    <!-- /.themesflat-carousel -->
                </div>
                <div class="box-body pt-20">
                    <div class="themesflat-carousel-box data-effect has-bullets bullet-circle bullet24 clearfix" data-gap="30" data-column="4" data-column2="2" data-column3="1" data-auto="true">
                        <div class="owl-carousel owl-theme">
                            <!-- <style>
                                @keyframes spinner-border {
                                    to {
                                        transform: rotate(360deg);
                                    }
                                }

                                .spinner-border {
                                    display: inline-block;
                                    width: 2rem;
                                    height: 2rem;
                                    vertical-align: text-bottom;
                                    border: 0.25em solid currentColor;
                                    border-right-color: transparent;
                                    border-radius: 50%;
                                    animation: spinner-border .75s linear infinite;
                                }

                                .spinner-border-sm {
                                    width: 1rem;
                                    height: 1rem;
                                    border-width: 0.2em;
                                }

                                @keyframes spinner-grow {
                                    0% {
                                        transform: scale(0);
                                    }

                                    50% {
                                        opacity: 1;
                                        transform: none;
                                    }
                                }

                                .spinner-grow {
                                    display: inline-block;
                                    width: 2rem;
                                    height: 2rem;
                                    vertical-align: text-bottom;
                                    background-color: currentColor;
                                    border-radius: 50%;
                                    opacity: 0;
                                    animation: spinner-grow .75s linear infinite;
                                }

                                .spinner-grow-sm {
                                    width: 1rem;
                                    height: 1rem;
                                }
                            </style> -->
                            <!-- Progress Project II -->
                            <div class="box box-carousel">
                                <div class="card-top">
                                    <div class="sm-f-wrap d-flex">
                                        <h5 class="bg-danger"></h5>
                                        <a href="project-details.html" class="h5 t-title">Project 01</a>
                                    </div>
                                </div>
                                <div class="card-center">
                                    <div class="box-body pt-10">
                                        <h6 class="font-w400 fs-20">Risk Matrix</h6>
                                        <div class="progress rounded mb-5 w-100" style="height: 35px; font-size:medium">
                                            <div class="progress-bar bg-green-light" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">4%</div>
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">6%</div>
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">10%</div>
                                            <div class="progress-bar bg-orange" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">18%</div>
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 20%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">20%</div>
                                        </div>
                                        <ul class="box-list mt-25">
                                            <h6 class="font-w400 fs-20">Devisasi: 2%</h6>
                                            <li>
                                                <span class="bg-blue square"></span>Plan Progress<span>32%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-blue w-10"></div>
                                            </div>
                                            <br>
                                            <li>
                                                <span class="bg-orange square"></span>Actual Progress<span>28%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-orange w-30"></div>
                                            </div>
                                        </ul>
                                        <div class="d-flex justify-content-between mt-17">
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-time-five fs-28 mr-9"></i>Update :
                                                23 February 2025
                                            </div>
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-user fs-28 mr-9"></i>PM :
                                                Rabudin
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box box-carousel">
                                <div class="card-top">
                                    <div class="sm-f-wrap d-flex">
                                        <h5 class="bg-danger"></h5>
                                        <a href="project-details.html" class="h5 t-title">Project 02</a>
                                    </div>
                                </div>
                                <div class="card-center">
                                    <div class="box-body pt-10">
                                        <h6 class="font-w400 fs-20">Risk Matrix</h6>
                                        <div class="progress rounded mb-5 w-100" style="height: 35px; font-size:medium">
                                            <div class="progress-bar bg-green-light" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">4%</div>
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">6%</div>
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">10%</div>
                                            <div class="progress-bar bg-orange" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">18%</div>
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 20%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">20%</div>
                                        </div>
                                        <ul class="box-list mt-25">
                                            <h6 class="font-w400 fs-20">Devisasi: 2%</h6>
                                            <li>
                                                <span class="bg-blue square"></span>Plan Progress<span>32%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-blue w-10"></div>
                                            </div>
                                            <br>
                                            <li>
                                                <span class="bg-orange square"></span>Actual Progress<span>28%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-orange w-30"></div>
                                            </div>
                                        </ul>
                                        <div class="d-flex justify-content-between mt-17">
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-time-five fs-28 mr-9"></i>Update :
                                                23 February 2025
                                            </div>
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-user fs-28 mr-9"></i>PM :
                                                Rabudin
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box box-carousel">
                                <div class="card-top">
                                    <div class="sm-f-wrap d-flex">
                                        <h5 class="bg-danger"></h5>
                                        <a href="project-details.html" class="h5 t-title">Project 03</a>
                                    </div>
                                </div>
                                <div class="card-center">
                                    <div class="box-body pt-10">
                                        <h6 class="font-w400 fs-20">Risk Matrix</h6>
                                        <div class="progress rounded mb-5 w-100" style="height: 35px; font-size:medium">
                                            <div class="progress-bar bg-green-light" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">4%</div>
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">6%</div>
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">10%</div>
                                            <div class="progress-bar bg-orange" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">18%</div>
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 20%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">20%</div>
                                        </div>
                                        <ul class="box-list mt-25">
                                            <h6 class="font-w400 fs-20">Devisasi: 2%</h6>
                                            <li>
                                                <span class="bg-blue square"></span>Plan Progress<span>32%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-blue w-10"></div>
                                            </div>
                                            <br>
                                            <li>
                                                <span class="bg-orange square"></span>Actual Progress<span>28%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-orange w-30"></div>
                                            </div>
                                        </ul>
                                        <div class="d-flex justify-content-between mt-17">
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-time-five fs-28 mr-9"></i>Update :
                                                23 February 2025
                                            </div>
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-user fs-28 mr-9"></i>PM :
                                                Rabudin
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box box-carousel">
                                <div class="card-top">
                                    <div class="sm-f-wrap d-flex">
                                        <h5 class="bg-danger"></h5>
                                        <a href="project-details.html" class="h5 t-title">Project 04</a>
                                    </div>
                                </div>
                                <div class="card-center">
                                    <div class="box-body pt-10">
                                        <h6 class="font-w400 fs-20">Risk Matrix</h6>
                                        <div class="progress rounded mb-5 w-100" style="height: 35px; font-size:medium">
                                            <div class="progress-bar bg-green-light" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">4%</div>
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">6%</div>
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">10%</div>
                                            <div class="progress-bar bg-orange" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">18%</div>
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 20%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">20%</div>
                                        </div>
                                        <ul class="box-list mt-25">
                                            <h6 class="font-w400 fs-20">Devisasi: 2%</h6>
                                            <li>
                                                <span class="bg-blue square"></span>Plan Progress<span>32%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-blue w-10"></div>
                                            </div>
                                            <br>
                                            <li>
                                                <span class="bg-orange square"></span>Actual Progress<span>28%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-orange w-30"></div>
                                            </div>
                                        </ul>
                                        <div class="d-flex justify-content-between mt-17">
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-time-five fs-28 mr-9"></i>Update :
                                                23 February 2025
                                            </div>
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-user fs-28 mr-9"></i>PM :
                                                Rabudin
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box box-carousel">
                                <div class="card-top">
                                    <div class="sm-f-wrap d-flex">
                                        <h5 class="bg-danger"></h5>
                                        <a href="project-details.html" class="h5 t-title">Project 05</a>
                                    </div>
                                </div>
                                <div class="card-center">
                                    <div class="box-body pt-10">
                                        <h6 class="font-w400 fs-20">Risk Matrix</h6>
                                        <div class="progress rounded mb-5 w-100" style="height: 35px; font-size:medium">
                                            <div class="progress-bar bg-green-light" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">4%</div>
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">6%</div>
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">10%</div>
                                            <div class="progress-bar bg-orange" role="progressbar" style="width: 20%" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">18%</div>
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: 20%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">20%</div>
                                        </div>
                                        <ul class="box-list mt-25">
                                            <h6 class="font-w400 fs-20">Devisasi: 2%</h6>
                                            <li>
                                                <span class="bg-blue square"></span>Plan Progress<span>32%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-blue w-10"></div>
                                            </div>
                                            <br>
                                            <li>
                                                <span class="bg-orange square"></span>Actual Progress<span>28%</span>
                                            </li>
                                            <div class="progress progress-sm w-100">
                                                <div class="progress-bar bg-orange w-30"></div>
                                            </div>
                                        </ul>
                                        <div class="d-flex justify-content-between mt-17">
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-time-five fs-28 mr-9"></i>Update :
                                                23 February 2025
                                            </div>
                                            <div class="deadline fs-18 font-w500 me-auto d-flex align-items-center">
                                                <i class="bx bxs-user fs-28 mr-9"></i>PM :
                                                Rabudin
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.owl-carousel -->
                    </div>
                    <!-- /.themesflat-carousel -->
                </div>
                <!-- End Progress Project -->
            </div>
        </div>
    </div>
    <!-- End Progress Detail Project -->
</div>

@endsection