@extends('layouts.index')
@section('main')
<div class="main-content dashboard">
    <div class="row">
        <div class="col-12">
            <div class="box">
                <!-- <div class="box-header">
                    <div class="me-auto">
                        <h4 class="card-title mb-6">Jaringan Gas</h4>
                        <p class="mb-0 fs-14 mt-9 ">Project Name</p>
                    </div>
                </div>
                <div class="box-body pt-20">
                    <div class="themesflat-carousel-box data-effect has-bullets bullet-circle bullet24 clearfix" data-gap="30" data-column="4" data-column2="2" data-column3="1" data-auto="true">
                        <div class="box box-carousel">
                            <div class="card-center">
                                <div class="card-body">
                                    <form>
                                        <div class="row">
                                            <div class="col-sm-6 mb-0">
                                                <div class="me-auto">
                                                    <p class="mb-0 fs-14 mt-9 ">Project Code</p>
                                                    <h4 class="card-title mb-6">XYZProject</h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-0">
                                                <div class="me-auto">
                                                    <p class="mb-0 fs-14 mt-9 ">Client</p>
                                                    <h4 class="card-title mb-6">PHR</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6 mb-0">
                                                <div class="me-auto">
                                                    <p class="mb-0 fs-14 mt-9 ">Report Number</p>
                                                    <h4 class="card-title mb-6"></h4>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-0">
                                                <div class="me-auto">
                                                    <p class="mb-0 fs-14 mt-9 ">Date</p>
                                                    <h4 class="card-title mb-6">17 Feb 2022</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12 mb-0">
                                                <div class="me-auto">
                                                    <p class="mb-0 fs-14 mt-9 ">Project Manager </p>
                                                    <h4 class="card-title mb-6">Jecky L. Panjaitan</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->

                <div class="box project">
                    <div class="box-header justify-content-center">
                        <h4 class="box-title tetx-center">Here will be full project name</h4>
                    </div>
                    <div class="divider"></div>
                    <!-- <div class="box-body d-flex justify-content-between pb-0">
                        <div class="team-name">
                            <a href="#" class="team">
                                <div class="icon"><i class="fas fa-tags"></i></div>
                                <h5>Project Manager Name</h5>
                            </a>
                        </div>
                        <div class="action">
                            <a href="qustionproject" class="comment">Monthly Report</a>
                            <a href="#" class="edit">Edit</a>
                            <a href="qustionproject" class="invite"><i class="fas fa-user-plus mr-5"></i>Forecase Mounth</a>
                        </div>
                    </div> -->
                    <div class="row">
                        <div class="col-4 col-xl-12 w-sm-100 mb-0">
                            <ul class="box-list mt-26 pr-67">
                                <li><span class="square"></span>Project Code:<span>JR039XXX</span></li>
                                <li><span class="square"></span>Report No:<span>MR0121</span></li>
                                <li><span class="square"></span>Issuance Mont<span>Maret</span></li>
                            </ul>
                        </div>
                        <div class="col-4 col-xl-12 w-sm-100 mb-0">
                            <ul class="box-list mt-26 pr-67">
                                <li><span class="square"></span>Client:<span>PHR</span></li>
                                <li><span class="square"></span>Start Project:<span>3 Februari 2023</span></li>
                                <li><span class="square"></span>Project Duration:<span>270 Days</span></li>
                            </ul>
                        </div>
                        <div class="col-4 col-xl-12 w-sm-100 mb-0">
                            <ul class="box-list mt-26 pr-67">
                                <li><span class="square"></span>Project Manager:<span>Dito Nandian</span></li>
                                <li><span class="square"></span>End Project:<span>3 December 2023</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="divider"></div>
                    <div class="box-header justify-content-center">
                        <h4 class="box-title tetx-center">Project Initial Information</h4>
                    </div>
                </div>
                <div class="row">
    
                    <div class="col-4 col-md-12">
                        
                        <div class="box-body pb-0 table-responsive activity mt-18">
                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                <thead>
                                    <tr class="top">
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Project Initial Information </th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Budgeting Planing</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">%</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Charter</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Contract Value </span> </a>
                                        </td>
                                        <td>4.194.366.000</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Project Value</span> </a>
                                        </td>
                                        <td>4.194.366.000</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Laba Kotor</span> </a>
                                        </td>
                                        <td>802.615.366</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span></span> </a>
                                        </td>
                                        <td>12%</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                       
                    </div>
                    <div class="col-4 col-md-12">
                        <div class="box-body pb-0 table-responsive activity mt-18">
                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                <thead>
                                    <tr class="top">
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Project Initial Information </th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Budgeting Planing</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">%</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Charter</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Budget at Completion</span> </a>
                                        </td>
                                        <td>4.194.366.000</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Biaya personil</span> </a>
                                        </td>
                                        <td>4.194.366.000</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Biaya Pihak ke-3</span> </a>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Biaya Non-Personil</span> </a>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-4 col-md-12">
                        <div class="box-body pb-0 table-responsive activity mt-18">
                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                <thead>
                                    <tr class="top">
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Project Initial Information </th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Budgeting Planing</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">%</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Charter</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex"> <span>Operating Expenditure</span> </a>
                                        </td>
                                        <td>4.194.366.000</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Inderect Cost</span> </a>
                                        </td>
                                        <td>4.194.366.000</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "> <span>Biaya OPEX</span> </a>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="#" class="d-flex "><span>Biaya Software</span> </a>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-3 col-sm-12">
            <div class="box left-dot">
                <div class="box-header pt-0">
                    <div class="me-auto">
                        <h6 class="card-title mb-0">This month activity</h6>
                    </div>
                </div>
                <div class="box-body pb-0 pt-39">
                    <ul class="message mb-2">
                        <li class="dlab-chat-user">
                            <div class="d-flex bd-highlight">
                                
                                <div class="user_info">
                                    <a class="h6" href="message.html">Activity</a>
                                    <p class="fs-14 mb-0">
                                        Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, 
                                        when an unknown printer took a galley of type and scrambled it to make a type specimen book. 
                                        It has survived not only five centuries, 
                                    </p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-3 col-sm-12">
            <div class="box left-dot">
                <div class="box-header pt-0">
                    <div class="me-auto">
                        <h6 class="card-title mb-0">Next Month Activity</h6>
                    </div>
                </div>
                <div class="box-body pb-0 pt-39">
                    <ul class="message mb-2">
                        <li class="dlab-chat-user">
                            <div class="d-flex bd-highlight">
                                <div class="user_info">
                                    <a class="h6" href="message.html">Detail Text</a>
                                    <p class="fs-14 mb-0">
                                        Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, 
                                        when an unknown printer took a galley of type and scrambled it to make a type specimen book. 
                                        It has survived not only five centuries,
                                    </p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-3 col-sm-12">
            <div class="box left-dot">
                <div class="box-header pt-0">
                    <div class="me-auto">
                        <h6 class="card-title mb-0">Risk</h6>
                    </div>
                </div>
                <div class="box-body pb-0 pt-39">
                    <ul class="message mb-2">
                        <li class="dlab-chat-user">
                            <div class="d-flex bd-highlight">
                                
                                <div class="user_info">
                                    <a class="h6" href="message.html">Detail Text</a>
                                    <p class="fs-14 mb-0">
                                        Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, 
                                        when an unknown printer took a galley of type and scrambled it to make a type specimen book. 
                                        It has survived not only five centuries,
                                    </p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-3 col-sm-12">
            <div class="box left-dot">
                <div class="box-header pt-0">
                    <div class="me-auto">
                        <h6 class="card-title mb-0">Mitigation</h6>
                    </div>
                </div>
                <div class="box-body pb-0 pt-39">
                    <ul class="message mb-2">
                        <li class="dlab-chat-user">
                            <div class="d-flex bd-highlight">
                                <div class="user_info">
                                    <a class="h6" href="message.html">Detail Text</a>
                                    <p class="fs-14 mb-0">
                                        Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, 
                                        when an unknown printer took a galley of type and scrambled it to make a type specimen book. 
                                        It has survived not only five centuries,
                                    </p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
   
    <div class="row">
        <!-- <div class="col-12 col-md-6 col-sm-12">
          
            <div class="box f-height">
                <div class="box-header d-flex justify-content-between mb-wrap">
                    <h3 class="mt-9 ml-5">This Mounth Activity</h3>
                </div>
                <div class="box-body pt-20">
                    <div id="charTimeline"></div>
                </div>
            </div>
        -->
        </div>
        
        <div class="row">
            <div class="col-6 col-sm-12">
                <!-- PROGRESS CHART -->
                <div class="box f-height">
                    <div class="box-header d-flex justify-content-between">
                        <h3 class="mt-9 fs-22">Progress</h3>
                    </div>
                    <div class="box-body pt-20">
                        <div id="grafikProgress"></div>
                    </div>
                </div>
                <!-- END PROGRESS CHART -->
            </div>
            <div class="col-6 col-sm-12">
                <!-- Man-Hrs CHART -->
                <div class="box f-height">
                    <div class="box-header d-flex justify-content-between">
                        <h3 class="mt-9 ml-5">Man-Hrs</h3>

                    </div>
                    <div class="box-body pt-20">
                        <div id="chartBar3" class="bar-chart"></div>
                    </div>
                </div>
                <!-- END Man-Hrs CHART -->
            </div>
        </div>
        
        <div class="col-12 col-sm-12">
            <div class="box f-height">
                <div class="box-header d-flex justify-content-between">
                    <h3 class="mt-9 fs-22">Earning Cost & Income</h3>
                    <ul class="card-list mb-0">
                        <li class="custom-label"><span></span>Complete</li>
                        <li class="custom-label"><span></span>Doing</li>
                    </ul>
                </div>
                <div class="box-body pt-20">
                    <div id="chartIncome"></div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-6 col-sm-12">
                <div class="box">
                    <div class="box f-height">
                        <div class="box-header d-flex justify-content-between">
                            <h3 class="mt-9 fs-22">Value & EAC</h3>
                            <ul class="card-list mb-0">
                                <li class="custom-label"><span></span>Complete</li>
                                <li class="custom-label"><span></span>Doing</li>
                            </ul>
                        </div>
                        <div class="box-body pt-20">
                            <div id="chartEAC"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-sm-12">
                <div class="box">
                    <div class="box f-height">
                        <div class="box-header d-flex justify-content-between">
                            <h3 class="mt-9 fs-22">CPI & SPI</h3>
                            <ul class="card-list mb-0">
                                <li class="custom-label"><span></span>Complete</li>
                                <li class="custom-label"><span></span>Doing</li>
                            </ul>
                        </div>
                        <div class="box-body pt-20">
                            <div id="chartSPI"></div>
                        </div>
                    </div>
                </div>
            </div>
                
        </div>
        <div class="row">
            <!-- Chart Progress & Cost -->
            <div class="col-6 col-xl-12 col-md-12 col-sm-12">
                <div class="box f-height">
                    <div class="box-header d-flex justify-content-between">
                        <h3 class="mt-9 ml-5">Progress Vs Budget</h3>

                    </div>
                    <div class="box-body pt-20">
                        <div id="grafikProgressBudget" class="bar-chart"></div>
                    </div>
                </div>
            </div>
            <!-- Chart Provit -->
            <div class="col-6 col-xl-12 col-md-12 col-sm-12">
                <div class="box f-height">
                    <div class="box-header d-flex justify-content-between">
                        <h3 class="mt-9 ml-5">Plan BAP</h3>

                    </div>
                    <div class="box-body pt-20">
                        <div id="grafikPlanBAP" class=""></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Chart Progress & Cost -->
            <div class="col-6 col-xl-12 col-md-12 col-sm-12">
                <div class="box f-height">
                    <div class="box-header d-flex justify-content-between">
                        <h3 class="mt-9 ml-5">Project Cost</h3>

                    </div>
                    <div class="box-body pt-20">
                        <div id="grafikProjectCost" class="bar-chart"></div>
                    </div>
                </div>
            </div>
            <!-- Chart Provit -->
            <div class="col-6 col-xl-12 col-md-12 col-sm-12">
                <div class="box f-height">
                    <div class="box-header d-flex justify-content-between">
                        <h3 class="mt-9 ml-5">Cashflow Status</h3>

                    </div>
                    <div class="box-body pt-20">
                        <div id="chartProvitMonth" class="bar-chart"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-sm-12">
            <div class="box ">
                <div class="box-header  pt-0">
                    <div class="me-auto">
                        <h4 class="card-title mb-0 fs-22">Detail Monthly Report</h4>

                    </div>
                </div>
                <div class="box-body pb-0 table-responsive activity mt-18">
                    <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                        <thead>
                            <tr class="top">
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Status Item</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Apr-22</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Mei-22</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Jun-22</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">July-22</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Agus-22</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Sep-22</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Oct-22</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Nov-22</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Des-22</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="odd">
                                <td>
                                    <ul>
                                        <li><input type="checkbox" value=""> Contrcat Value</li>
                                        <li><input type="checkbox" value=""> Budgeting Plan PMP</li>
                                        <li><input type="checkbox" value=""> Gross Profit PMP</li>
                                        <li><input type="checkbox" value=""> % Margin PMP</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <!-- <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class='bx bx-dots-horizontal-rounded'></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                        </div>
                                    </div>
                                </td> -->
                            </tr>
                            <tr class="odd">
                                <td>
                                <ul>
                                        <li><input type="checkbox" value=""> Planned Progress</li>
                                        <li><input type="checkbox" value=""> Cumulative Planned Progress</li>
                                        <li><input type="checkbox" value=""> Actual Progress</li>
                                        <li><input type="checkbox" value=""> Cumulative Actual Progress </li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <!-- <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class='bx bx-dots-horizontal-rounded'></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                        </div>
                                    </div>
                                </td> -->
                            </tr>
                            <tr class="odd">
                                <td>
                                <ul>
                                        <li><input type="checkbox" value=""> Planned Cost</li>
                                        <li><input type="checkbox" value=""> Cumulative Planned Cost </li>
                                        <li><input type="checkbox" value=""> Actual Cost (AC)</li>
                                        <li><input type="checkbox" value=""> Cumulative Actual Cost (CAC)</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <!-- <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class='bx bx-dots-horizontal-rounded'></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                        </div>
                                    </div>
                                </td> -->
                            </tr>
                            <tr class="odd">
                                <td>
                                <ul>
                                        <li><input type="checkbox" value=""> Plan Income</li>
                                        <li><input type="checkbox" value=""> Cumulative Plan Income</li>
                                        <li><input type="checkbox" value=""> Actual Income </li>
                                        <li><input type="checkbox" value=""> Cumulative Actual Income</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <!-- <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class='bx bx-dots-horizontal-rounded'></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                        </div>
                                    </div>
                                </td> -->
                            </tr>
                            <tr class="odd">
                                <td>
                                <ul>
                                        <li><input type="checkbox" value=""> Third Party Value 1</li>
                                        <li><input type="checkbox" value=""> Third Party 1 Cum. Cost</li>
                                        <li><input type="checkbox" value=""> Third Party Value 2</li>
                                        <li><input type="checkbox" value=""> Third Party 2 Cum. Cost</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <!-- <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class='bx bx-dots-horizontal-rounded'></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                        </div>
                                    </div>
                                </td> -->
                            </tr>
                            <tr class="odd">
                                <td>
                                <ul>
                                        <li><input type="checkbox" value=""> Planned Value (PV)</li>
                                        <li><input type="checkbox" value=""> Cum. Planned Value (CPV)</li>
                                        <li><input type="checkbox" value=""> Earned Value (EV)</li>
                                        <li><input type="checkbox" value=""> Cum. Earned Value (CEV)</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <!-- <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class='bx bx-dots-horizontal-rounded'></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                        </div>
                                    </div>
                                </td> -->
                            </tr>
                            <tr class="odd">
                                <td>
                                <ul>
                                        <li><input type="checkbox" value=""> Man - hrs total Plan</li>
                                        <li><input type="checkbox" value=""> Planned Man-hrs</li>
                                        <li><input type="checkbox" value=""> Actual Man-hrs</li>
                                        <li><input type="checkbox" value=""> Cum. Actual Man-hrs</li>
                                        <li><input type="checkbox" value=""> Earned Man-hrs</li>
                                        <li><input type="checkbox" value=""> Cum. Earned Man-hrs</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <!-- <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class='bx bx-dots-horizontal-rounded'></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                        </div>
                                    </div>
                                </td> -->
                            </tr>
                            <tr class="odd">
                                <td>
                                <ul>
                                        <li><input type="checkbox" value=""> CPI</li>
                                        <li><input type="checkbox" value=""> SPI</li>
                                        <li><input type="checkbox" value=""> EAC</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                        <li>Null</li>
                                    </ul>
                                </td>
                                <!-- <td>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class='bx bx-dots-horizontal-rounded'></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                        </div>
                                    </div>
                                </td> -->
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection