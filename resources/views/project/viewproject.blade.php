@extends('layouts.index')
@section('main')
<div class="main-content client">
    <div class="row">
    <div class="col-12">
        <div class="box project">
            <div class="box-header">
                <h4 class="box-title">Here will be full project name</h4>
                <div class="box-right d-flex">
                    <a class="btn" href="mainreport">Print Report</a>
                    
                    <div class="dropdown ml-14">
                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class='bx bx-dots-vertical-rounded fs-22'></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_project"><i class="bx bx-trash"></i> Delete</a>
                            <a class="dropdown-item" href="#"><i class="bx bx-edit mr-5"></i>Edit</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="divider"></div>
            <div class="box-body d-flex justify-content-between pb-0">
                <div class="team-name">
                    <a href="#" class="team">
                        <div class="icon"><i class="fas fa-tags"></i></div>
                        <h5>Project Manager Name</h5>
                    </a>
                </div>
                <div class="action">
                    <a href="addmonthlyreport" class="comment">Monthly Report</a>
                    <a href="#" class="edit">Edit</a>
                    <!-- <a href="addmonthlyreport" class="invite"><i class="fas fa-user-plus mr-5"></i>Forecase Mounth</a> -->
                </div>
            </div>
            <div class="divider"></div>
            <div class="box-body content">
                <h4 class="title">Project Description</h4>
                <p class="fs-18 font-w400 font-main mt-27 mb-29">Etiam convallis elementum sapien, a aliquam turpis aliquam vitae. Praesent sollicitudin felis vel mi facilisis posuere. Nulla ultrices facilisis justo, non varius nisl semper vel. Interdum et malesuada fames ac ante ipsum primis
                    in faucibus. Phasellus at ante mattis, condimentum velit et, dignissim nunc. Integer quis tincidunt purus. Duis dignissim mauris vel elit commodo.</p>
                
                <h6 class="mt-30">Proin rutrum ipsum quis sem faucibus, in elementum mi dignissim.</h6>
                <p class="mt-32 fs-18">Cras eu elit congue, placerat dui ut, tincidunt nisl. Nulla leo elit, pharetra bibendum justo quis, cursus consectetur erat. Sed nec posuere turpis. Maecenas nec bibendum purus. Nulla fringilla, lorem iaculis iaculis fermentum,
                    ligula nibh mollis ipsum, et scelerisque risus ante eu sem. Phasellus ac sagittis nisi. Suspendisse potenti. Nunc volutpat dui ipsum. Suspendisse potenti.</p>
                <ul class="list-img">
                    <li>
                        <div class="img-dv"><img src="template/images/product/project-01.jpg" alt=""></div>

                    </li>
                    <li>
                        <div class="img-dv"><img src="template/images/product/project-02.jpg" alt=""></div>

                    </li>
                    <li>
                        <div class="img-dv"><img src="template/images/product/project-03.jpg" alt=""></div>

                    </li>
                    <li>
                        <div class="img-dv">
                            <img src="template/images/product/project-04.jpg" alt="">
                            <div class="overlay-1"></div>
                            <a href="#" class="more">
                                <h5 class="text-white">+ More 5 files</h5>
                            </a>

                        </div>


                    </li>
                </ul>

            </div>
        </div>
    </div>
  
    <div class="row">
        <div class="col-6 col-md-6 col-sm-12 mb-0">
            <div class="row">
                <div class="col-6 col-xl-12 col-sm-12">
                    <div class="box">
                        <div class="box-body d-flex pb-0">
                            <div class="me-auto">
                                <h4 class="numb fs-30 font-wb">235.455.000</h4>
                                <h5 class="card-title fs-18 font-w400">Contract Value</h5>
                            </div>
                            <div id="total-revenue-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-12 col-sm-12">
                    <div class="box">
                        <div class="box-body d-flex pb-0">
                            <div class="me-auto">
                                <h4 class="numb fs-30 font-wb">116.100.400</h4>
                                <h5 class="card-title fs-18 font-w400">Gross Profit</h5>
                            </div>
                            <div id="total-revenue-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="box f-height">
                        <div class="box-header d-flex justify-content-between">
                            <h3 class="mt-9 ml-5">Man-hrs</h3>

                        </div>
                        <div class="box-body pt-20">
                            <div id="chartBar3" class="bar-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="box ">
                        <div class="box-header  pt-0">
                            <div class="me-auto">
                                <h4 class="card-title mb-0 fs-22">History Report</h4>

                            </div>
                            <div class="card-options pr-3">
                                <div class="dropdown"> <a href="#" class="btn ripple btn-outline-light dropdown-toggle fs-14" data-bs-toggle="dropdown" aria-expanded="false"> See All <i class="feather feather-chevron-down"></i> </a>
                                    <ul class="dropdown-menu dropdown-menu-end" role="menu" style="">
                                        <li><a href="#">Monthly</a></li>
                                        <li><a href="#">Yearly</a></li>
                                        <li><a href="#">Weekly</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="box-body pb-0 table-responsive activity mt-18">
                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                <thead>
                                    <tr class="top">
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Report No</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Month</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 87.9844px;">Status</th>
                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 87.9844px;">Approver</th>
                                        <th class="border-bottom-0 sorting_disabled fs-14 font-w500" rowspan="1" colspan="1" style="width: 145.391px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr class="odd">
                                        <td>
                                            <a href="detailmonth" class="d-flex "> <span>Re-02-V1</span> </a>
                                        </td>
                                        <td>
                                            <a href="detailmonth" class="d-flex "> <span>March</span> </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">Completed</span>
                                        </td>
                                        <td>
                                            <a href="detailmonthly" class="d-flex "> <span>Muharir</span> </a>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class='bx bx-dots-horizontal-rounded'></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="odd">
                                        <td>
                                            <a href="detailmonth" class="d-flex "> <span>Re-02-V1</span> </a>
                                        </td>
                                        <td>
                                            <a href="detailmonth" class="d-flex "> <span>April</span> </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-danger">Reject</span>
                                        </td>
                                        <td>
                                            <a href="detailmonthly" class="d-flex "> <span>Muharir</span> </a>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class='bx bx-dots-horizontal-rounded'></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_client"><i class="bx bx-trash"></i> Delete</a>
                                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit_client"><i class="bx bx-edit mr-5"></i>Edit</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-6 col-sm-12 mb-0">
            <div class="row">
                
                <div class="col-6 col-xl-12 col-sm-12">
                    <div class="box">
                        <div class="box-body d-flex pb-0">
                            <div class="me-auto">
                                <h4 class="numb fs-30">119.354.600</h4>
                                <h5 class="card-title fs-18 font-w400">Project Budget</h5>
                            </div>
                            <div id="total-revenue-chart-1"></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-12 col-sm-12">
                    <div class="box">
                        <div class="box-body d-flex pb-0">
                            <div class="me-auto">
                                <h4 class="numb fs-30">200.000.000</h4>
                                <h5 class="card-title fs-18 font-w400">Charter</h5>
                            </div>
                            <div id="total-revenue-chart-1"></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-12 col-md-12 col-sm-12">
                    <div class="box">
                        <div class="box-body center">
                            <div class="w-100"><span class="donut-2 w-100" data-peity='{ "fill": ["#9B8DFF", "#E4EAF8"]}'>228,134</span>
                            </div>
                            <h5 class="fs-20 mb-0 mt-20 font-w500 color-text mt-28">On Progress<span class="text-primary font-w600 pl-8">50% </span></h5>
                            <h5 class="fs-22 mt-18 mb-10 font-wb">Workload Dashboard For CMS Website</h5>
                            <p class="fs-18 mt-18">Praesent eu dolor eu orci vehicula euismod.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="box">
                        <div class="box-header">
                            <h4 class="box-title mb-22">Activity Month</h4>
                            
                        </div>
                        <div class="box-body">
                            <div class="content-item mb-wrap">
                                <div class="left">
                                    <h5 class="font-w500">March</h5>
                                </div>
                                <div class="right bg-primary">
                                    <div class="content-box w-100">
                                        <h5 class="font-wb text-white fs-20">iOs Dev team meeting
                                        <h6 class="font-w400 text-w07">14 March 2023</h6></h5>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="content-item mb-wrap mb-32">
                                <div class="left">
                                    <h5 class="font-w500">April</h5>
                                </div>
                                <div class="right">
                                    <div class="content-box w-100">
                                        <h5 class="font-w500">Process 
                                        <h6 class="font-w400 mt-10">14 April 2023</h6></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-3 col-sm-12">
            <div class="box">
                <div class="box-header pt-0">
                    <div class="me-auto">
                        <h4 class="card-title mb-0">This month activity</h4>
                    </div>
                </div>
                <div class="box-body pb-0 pt-39">
                    <ul class="message mb-2">
                        <li class="dlab-chat-user">
                            <div class="d-flex bd-highlight">
                                
                                <div class="user_info">
                                    <a class="h6" href="message.html">Activity</a>
                                    <p class="fs-14 mb-0">05 Maret 2023</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-3 col-sm-12">
            <div class="box">
                <div class="box-header pt-0">
                    <div class="me-auto">
                        <h4 class="card-title mb-0">Next Month Activity</h4>
                    </div>
                </div>
                <div class="box-body pb-0 pt-39">
                    <ul class="message mb-2">
                        <li class="dlab-chat-user">
                            <div class="d-flex bd-highlight">
                                <div class="user_info">
                                    <a class="h6" href="message.html">Detail Text</a>
                                    <p class="fs-14 mb-0">date</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-3 col-sm-12">
            <div class="box">
                <div class="box-header pt-0">
                    <div class="me-auto">
                        <h4 class="card-title mb-0">Risk</h4>
                    </div>
                </div>
                <div class="box-body pb-0 pt-39">
                    <ul class="message mb-2">
                        <li class="dlab-chat-user">
                            <div class="d-flex bd-highlight">
                                
                                <div class="user_info">
                                    <a class="h6" href="message.html">Detail Text</a>
                                    <p class="fs-14 mb-0">date</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-3 col-sm-12">
            <div class="box">
                <div class="box-header pt-0">
                    <div class="me-auto">
                        <h4 class="card-title mb-0">Mitigation</h4>
                    </div>
                </div>
                <div class="box-body pb-0 pt-39">
                    <ul class="message mb-2">
                        <li class="dlab-chat-user">
                            <div class="d-flex bd-highlight">
                                <div class="user_info">
                                    <a class="h6" href="message.html">Detail Text</a>
                                    <p class="fs-14 mb-0">date</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div> -->
    </div>
    
</div>
<!-- APP JS -->
<script src="template/js/main.js"></script>
<script src="template/js/dashboard.js"></script>
<script src="template/js/shortcode.js"></script>
<script src="template/js/pages/dashboard.js"></script>
@endsection