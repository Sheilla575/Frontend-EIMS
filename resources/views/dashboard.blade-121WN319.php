@extends('layouts.index')
@section('main')
<div class="main-content">
    <div class="row">
        <div class="col-12 col-md-12 col-sm-12">
            <div class="box-header pt-0 pl-0 ms-0 mb-4 mt-4 border-bottom-0 responsive-header">
                <h4 class="box-title fs-22">Overview All Project</h4>
            </div>
            <div class="box card-box mb-20 dark">
                <div class="icon-box bg-color-2">
                    <div class="icon bg-icon-2">
                        <i class='bx bx-dollar'></i>
                    </div>
                    <div class="content click-c">
                        <h5 class="title-box fs-18 mt-2">Contract Value (Exld PPN)</h5>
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
                        <h5 class="title-box fs-18 mt-2">Opex</h5>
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
                        <h5 class="title-box fs-18 mt-2">Indirect (PB-84 & 87)</h5>
                        <div class="themesflat-counter fs-20 font-wb color-11">
                            <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 15.000.000</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="">
            <div class="box-header pt-0 pl-0 ms-0 mb-4 mt-4 border-bottom-0 responsive-header">
                <h4 class="box-title fs-22">Man-hours Project</h4>
            </div>
            <div class="row">
                <div class="col-3 col-xl-6 col-md-6 col-sm-12">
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
                <div class="col-3 col-xl-6 col-md-6 col-sm-12">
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
                <div class="col-3 col-xl-6 col-md-6 col-sm-12">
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
                <div class="col-3 col-xl-6 col-md-6 col-sm-12">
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


        <div class="row">
            <div class="">
                <div class="box-header pt-0 pl-0 ms-0 mb-4 mt-4 border-bottom-0 responsive-header">
                    <h4 class="box-title fs-22">Current</h4>
                </div>
            </div>
            <div class="col-8 col-md-12 col-sm-12 ">
                <!-- Grafik Default 04 Aug 2024 
                 Grafik Earning Value Income digabung |
                 kedalam satu card yang dengan grafik 
                 cashflow 
                -->
                <div class="col-12 col-xl-12 col-md-12 col-sm-12">


                    <div class="row">
                        <div class="box card-box">
                            <!-- Earning -->
                            <div class="icon-box bg-color-3">
                                <div class="icon bg-icon-3">
                                    <i class='bx bx-dollar'></i>
                                </div>
                                <div class="content click-c">
                                    <h5 class="title-box fs-18 mt-2">Earning (BAP)</h5>
                                    <div class="themesflat-counter fs-20 font-wb color-3">
                                        <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 48.729.072.012</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Cost -->
                            <div class="icon-box bg-color-5">
                                <div class="icon bg-icon-5">
                                    <i class='bx bx-dollar color-white'></i>
                                </div>
                                <div class="content click-c">
                                    <h5 class="title-box fs-18 mt-2">Actual Cost</h5>
                                    <div class="themesflat-counter fs-20 font-wb color-4">
                                        <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp Rp 35.780.258.466</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Income -->
                            <div class="icon-box bg-color-1">
                                <div class="icon bg-icon-1">
                                    <i class='bx bx-dollar'></i>
                                </div>
                                <div class="content">
                                    <h5 class="title-box fs-18 mt-2">Income</h5>
                                    <div class="themesflat-counter fs-20 font-wb color-1">
                                        <span class="number" data-from="0" data-to="1225" data-speed="2500" data-inviewport="yes">Rp 12.948.813.546</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="box">
                            <div class="box-body">

                                <!-- Grafik Chart Erning Cost dan Income -->
                                <div id="chartdashboard" class="bar-chart "></div>
                                <br>
                                <!-- Grafik Chart Cashflow-->
                                <div id="chartIncome" class="bar-chart "></div>
                                <!-- Table List Project -->
                                <div class="box">
                                    <div class="row">
                                        <div class="col-md-12 col-xl-10 mb-0">
                                            <div class="row">
                                                <div class="col-md-12 col-xl-12">
                                                    <div class="form-group"> <label class="form-label">Search Project:</label> <select name="attendance" class="form-control custom-select select2 select2-hidden-accessible" data-placeholder="Select Priority" tabindex="-1" aria-hidden="true"
                                                            data-select2-id="select2-data-16-akyu">
                                                            <option label="Select Priority" data-select2-id="select2-data-18-ezae"></option>
                                                            <option value="1">Proposal</option>
                                                            <option value="2">Ongoing</option>
                                                            <option value="3">Complete</option>
                                                        </select>
                                                        <span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="select2-data-17-6y8j" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-attendance-ws-container" aria-controls="select2-attendance-ws-container"><span class="select2-selection__rendered" id="select2-attendance-ws-container" role="textbox" aria-readonly="true" title="Select Priority"></span>
                                                                    <span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span>
                                                                </span>
                                                            </span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-xl-2 mb-0 mt-5">
                                            <div class="form-group mt-32"> <a href="#" class="btn bg-primary btn-block color-white">Search</a> </div>
                                        </div>
                                    </div>
                                    <div class="box-body pb-0 table-responsive activity mt-18">
                                        <h4>Top 5 Project Income Tahun 2024</h4>
                                        <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer" id="task-profile" role="grid">
                                            <thead>
                                                <tr class="top">
                                                    <th class="border-bottom-0 text-center sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 26.6562px;">No</th>
                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Title Project</th>
                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Cum Actual Earning</th>
                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 71.875px;">Cum Actual Cost</th>
                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 71.875px;">Cum Actual Income</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="odd">
                                                    <td class="text-center">1</td>
                                                    <td>
                                                        <a href="information-project" class="d-flex "> <span>Analisa GTCP dan Vibration Pagardewa</span> </a>
                                                    </td>
                                                    <td>6.781.276.674</td>
                                                    <td>Rp 235.000.000</td>
                                                    <td>Rp 3.154.100.448</td>
                                                </tr>
                                                <tr class="odd">
                                                    <td class="text-center">2</td>
                                                    <td>
                                                        <a href="information-project" class="d-flex "> <span>Blanket Engineering Kilang Pertamina Internasional (KPI)</span> </a>
                                                    </td>
                                                    <td>6.781.276.674</td>
                                                    <td>Rp 235.000.000</td>
                                                    <td>Rp 3.154.100.448</td>
                                                </tr>
                                                <tr class="odd">
                                                    <td class="text-center">3</td>
                                                    <td>
                                                        <a href="information-project" class="d-flex "> <span>Blanket Engineering Pertagas</span> </a>
                                                    </td>
                                                    <td>6.781.276.674</td>
                                                    <td>Rp 235.000.000</td>
                                                    <td>Rp 3.154.100.448</td>
                                                </tr>
                                                <tr class="odd">
                                                    <td class="text-center">4</td>
                                                    <td>
                                                        <a href="information-project" class="d-flex "> <span>Blanket Engineering Kilang Pertamina Internasional (KPI)</span> </a>
                                                    </td>
                                                    <td>6.781.276.674</td>
                                                    <td>Rp 235.000.000</td>
                                                    <td>Rp 3.154.100.448</td>
                                                </tr>
                                                <tr class="odd">
                                                    <td class="text-center">5</td>
                                                    <td>
                                                        <a href="information-project" class="d-flex "> <span>ASISTENSI MANAJEMEN INTEGRITAS & INFORMASI INFRASTRUKTUR OPERASI SALES AND OPERATION REGION II</span> </a>
                                                    </td>
                                                    <td>6.781.276.674</td>
                                                    <td>Rp 235.000.000</td>
                                                    <td>Rp 3.154.100.448</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Grafik Default  -->

                <!-- Grafik Chart EVM (Earned Value Method) -->
                <div class="col-12 col-xl-12 col-md-12 col-sm-12">
                    <div class="box">
                        <div class="box-header">
                            <div class="me-auto">
                                <h3 class="card-title font-w400 mb-20">Grafik Earning Value</h3>
                                <div class="count-number d-flex">
                                </div>
                            </div>
                        </div>
                        <div class="box-body">
                            <!-- hasil grafik hanya sampel sebagai tampilan, tetap menggunakan yang sudah terkoneksi dengan Power BI  -->
                            <div id="cahrtEACDashboard" class="bar-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4 col-md-12 col-sm-12 ">
                <!-- Total Project -->
                <div class="col-12 col-xl-12 col-sm-12">
                    <div class="box">
                        <div class="box-body d-flex pb-0">
                            <div class="me-auto">
                                <h2 class="box-title">Total Project </h2>
                                <div class="d-flex align-items-center">
                                    <h4 class="mb-0 font-wb fs-30 mt-23">27</h4>
                                    <div class="text-primary transaction-caret">
                                        <!-- <i class="bx bxs-up-arrow"></i> -->
                                        <p class="mb-0 text-primary fs-18 font-w400 mt-14 ml-7">On Progress</p>
                                    </div>
                                </div>
                            </div>
                            <div class="me-auto">
                                <h2 class="box-title">33</h2>
                                <div class="d-flex align-items-center mt-5">
                                    <h4 class="mb-0 font-wb fs-30 mt-23">7</h4>
                                    <div class="text-success transaction-caret">
                                        <!-- <i class="bx bxs-up-arrow"></i> -->
                                        <p class="mb-0 text-success fs-18 font-w400 mt-14 ml-7">Complete</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Total Project -->
                <!-- Total Proposal -->
                <div class="col-12 col-xl-12 col-sm-12">
                    <div class="box">
                        <div class="box-body d-flex pb-0">
                            <div class="me-auto">
                                <h2 class="box-title">Total Proposal </h2>
                                <div class="d-flex align-items-center">
                                    <h4 class="mb-0 font-wb fs-30 mt-23">0</h4>
                                    <div class="text-primary transaction-caret">
                                        <!-- <i class="bx bxs-up-arrow"></i> -->
                                        <p class="mb-0 text-primary fs-18 font-w400 mt-14 ml-7">On Progress</p>
                                    </div>
                                </div>
                            </div>
                            <div class="me-auto">
                                <h2 class="box-title">0</h2>
                                <div class="d-flex align-items-center mt-5">
                                    <h4 class="mb-0 font-wb fs-30 mt-23">0</h4>
                                    <div class="text-success transaction-caret">
                                        <!-- <i class="bx bxs-up-arrow"></i> -->
                                        <p class="mb-0 text-success fs-18 font-w400 mt-14 ml-7">Complete</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Total Proposal -->
                <!-- List PM & Recent Activity -->
                <div class="col-12 col-xl-12 col-md-12 col-sm-12">
                    <div class="box">
                        <div class="box-header  pt-0 align-items-start">
                            <div class="me-auto">
                                <h4 class="card-title mb-0 fs-22">Recent Activity</h4>
                                <p class="mt-6 fs-14 mb-14">Project Manager</p>
                            </div>
                            <div class="card-options pr-3">
                                <div class="">
                                    <a href="#" class="btn ripple btn-outline-light fs-22" aria-expanded="false">
                                        26
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="box-body pb-0">
                            <ul class="message mb-2">
                                <li class="dlab-chat-user 1">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <!-- Kapan Waktu terakhir login ke dalam sistem PROMS -->
                                            <!-- untuk penambahan ini optional, dan jika tidak bisa untuk diprocess saat ini bisa 
                                             untuk dihilangkan -->
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 2">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 3">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-green">
                                            <img src="./images/avatar/message-03.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 4">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 5">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 6">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 7">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 8">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-green">
                                            <img src="./images/avatar/message-03.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 9">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 10">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 11">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 12">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 13">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-green">
                                            <img src="./images/avatar/message-03.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 14">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 15">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 16">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 17">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 18">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-green">
                                            <img src="./images/avatar/message-03.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 19">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user 20">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont">
                                            <img src="./images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-pink">
                                            <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Ryan Nolan</a>
                                            <p class="fs-13 mb-0">25 Min ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                                <li class="dlab-chat-user">
                                    <div class="d-flex bd-highlight">
                                        <div class="img_cont border-green">
                                            <img src="./images/avatar/message-03.png" class="rounded-circle user_img" alt="" />
                                        </div>
                                        <div class="user_info">
                                            <a class="fs-15 font-w500 mt-5 mb-5" href="message.html">Lucinda Massey</a>
                                            <p class="fs-13 mb-0">2 Hour ago</p>
                                        </div>
                                    </div>
                                    <div class="card-options me-0 d-flex align-items-center">
                                        <a href="#" class="fs-14">21 Total Project, 5 Total Proposal</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- End List PM & Recent Activity -->
            </div>
        </div>


        <!-- All Progress Detail Project -->
        <!-- pada section tidak perlu diupdate karena yang sudah ada di Production sudah OKE -->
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
                            <h4 class="card-title mb-6">Progress Detail Project</h4>
                            <p class="mb-0 fs-14 mt-9 ">Lorem ipsum dolor sit amet</p>
                        </div>
                    </div>
                    <!-- Progress Project -->
                    <div class="box-body pt-20">
                        <div class="themesflat-carousel-box data-effect has-bullets bullet-circle bullet24 clearfix" data-gap="30" data-column="4" data-column2="2" data-column3="1" data-auto="true">
                            <div class="owl-carousel owl-theme">
                                <!-- Progress Project -->
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">AS</h5>
                                            <a href="project-details.html" class="h5 t-title">Asanti SOR I</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Update By: Andi Jafar, 23 November 2023</h6>
                                        <h6 class="font-w400 fs-16">Devisasi: 2%</h6>
                                        <div class="box-body pt-10">
                                            <div id="grosProfit1"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">AR</h5>
                                            <a href="project-details.html" class="h5 t-title">Asanti SOR II</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Update By: Andi Jafar, 23 November 2023</h6>
                                        <h6 class="font-w400 fs-16">Devisasi: 5%</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit7"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">AO</h5>
                                            <a href="project-details.html" class="h5 t-title">Asanti SOR III</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Update By: Andi Jafar, 23 November 2023</h6>
                                        <h6 class="font-w400 fs-16">Devisasi: 5%</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit8"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">J</h5>
                                            <a href="project-details.html" class="h5 t-title">Jargas</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Update By: Andi Jafar, 23 November 2023</h6>
                                        <h6 class="font-w400 fs-16">Devisasi: 5%</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit9"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">G</h5>
                                            <a href="project-details.html" class="h5 t-title">Gold App</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Task Done:23/45</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit10"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.owl-carousel -->
                        </div>
                        <!-- /.themesflat-carousel -->
                    </div>
                    <div class="box-body pt-20">
                        <div class="themesflat-carousel-box data-effect has-bullets bullet-circle bullet24 clearfix" data-gap="30" data-column="4" data-column2="2" data-column3="1" data-auto="true">
                            <div class="owl-carousel owl-theme">
                                <!-- Progress Project -->
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">AS</h5>
                                            <a href="project-details.html" class="h5 t-title">Asanti SOR I</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Update By: Andi Jafar, 23 November 2023</h6>
                                        <h6 class="font-w400 fs-16">Devisasi: 5%</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit3"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">AR</h5>
                                            <a href="project-details.html" class="h5 t-title">Asanti SOR II</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Update By: Andi Jafar, 23 November 2023</h6>
                                        <h6 class="font-w400 fs-16">Devisasi: 5%</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit4"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">AO</h5>
                                            <a href="project-details.html" class="h5 t-title">Asanti SOR III</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Update By: Andi Jafar, 23 November 2023</h6>
                                        <h6 class="font-w400 fs-16">Devisasi: 5%</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit5"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">J</h5>
                                            <a href="project-details.html" class="h5 t-title">Jargas</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Update By: Andi Jafar, 23 November 2023</h6>
                                        <h6 class="font-w400 fs-16">Devisasi: 5%</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit6"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box box-carousel">
                                    <div class="card-top">
                                        <div class="sm-f-wrap d-flex">
                                            <h5 class="icon-gold text-white bg-green">G</h5>
                                            <a href="project-details.html" class="h5 t-title">Gold App</a>
                                        </div>
                                        <div class="dropdown">
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Detail</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_project"><i class="bx bx-edit mr-5"></i>Edit</a>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-center">
                                        <h6 class="font-w400 fs-16">Task Done:23/45</h6>
                                        <div class="box-body pt-20">
                                            <div id="grosProfit3"></div>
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

        <!-- Tidak Digunakan  -->
        <div class="row">
            <!-- Project Manager -->
            <!-- <div class="col-12 col-sm-12">
                <div class="box">
                    <div class="box-header pt-0">
                        <div class="me-auto">
                            <h4 class="card-title mb-0">Project Manager</h4>
                        </div>
                    </div>
                    <div class="box-body pb-0 pt-39">
                        <div class="row">
                            <div class="col-6">
                                <ul class="message mb-2">
                                    <li class="dlab-chat-user">
                                        <div class="d-flex bd-highlight">
                                            <div class="img_cont">
                                                <img src="template/images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                            </div>
                                            <div class="user_info">
                                                <a class="h6" href="userprofile">Richard Coleman</a>
                                                <p class="fs-14 mb-0">21 Total Project, 5 Total Proposal</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dlab-chat-user">
                                        <div class="d-flex bd-highlight">
                                            <div class="img_cont border-pink">
                                                <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                            </div>
                                            <div class="user_info">
                                                <a class="h6" href="userprofile">Jessica Elliot</a>
                                                <p class="fs-14 mb-0">21 Total Project, 5 Total Proposal</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dlab-chat-user">
                                        <div class="d-flex bd-highlight">
                                            <div class="img_cont border-green">
                                                <img src="./images/avatar/message-03.png" class="rounded-circle user_img" alt="" />
                                            </div>
                                            <div class="user_info">
                                                <a class="h6" href="userprofile">Steve Ford</a>
                                                <p class="fs-14 mb-0">21 Total Project, 5 Total Proposal</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dlab-chat-user">
                                        <div class="d-flex bd-highlight">
                                            <div class="img_cont border-blue">
                                                <img src="./images/avatar/message-04.png" class="rounded-circle user_img" alt="" />
                                            </div>
                                            <div class="user_info">
                                                <a class="h6" href="userprofile">Mary Ann Lucas</a>
                                                <p class="fs-14 mb-0">21 Total Project, 5 Total Proposal</p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="message mb-2">
                                    <li class="dlab-chat-user">
                                        <div class="d-flex bd-highlight">
                                            <div class="img_cont">
                                                <img src="template/images/avatar/message-01.png" class="rounded-circle user_img" alt="" />
                                            </div>
                                            <div class="user_info">
                                                <a class="h6" href="userprofile">Richard Coleman</a>
                                                <p class="fs-14 mb-0">21 Total Project, 5 Total Proposal</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dlab-chat-user">
                                        <div class="d-flex bd-highlight">
                                            <div class="img_cont border-pink">
                                                <img src="./images/avatar/message-02.png" class="rounded-circle user_img" alt="" />
                                            </div>
                                            <div class="user_info">
                                                <a class="h6" href="userprofile">Jessica Elliot</a>
                                                <p class="fs-14 mb-0">21 Total Project, 5 Total Proposal</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dlab-chat-user">
                                        <div class="d-flex bd-highlight">
                                            <div class="img_cont border-green">
                                                <img src="./images/avatar/message-03.png" class="rounded-circle user_img" alt="" />
                                            </div>
                                            <div class="user_info">
                                                <a class="h6" href="userprofile">Steve Ford</a>
                                                <p class="fs-14 mb-0">21 Total Project, 5 Total Proposal</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dlab-chat-user">
                                        <div class="d-flex bd-highlight">
                                            <div class="img_cont border-blue">
                                                <img src="./images/avatar/message-04.png" class="rounded-circle user_img" alt="" />
                                            </div>
                                            <div class="user_info">
                                                <a class="h6" href="userprofile">Mary Ann Lucas</a>
                                                <p class="fs-14 mb-0">21 Total Project, 5 Total Proposal</p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</div>

@endsection