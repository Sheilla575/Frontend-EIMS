@extends('layouts.index')
@section('main')
<div class="main-content user">
    <div class="row">
        <div class="col-9 col-xl-12">
            <div class="box card-box mb-20">
                <div class="icon-box bg-color-1">
                    <div class="icon bg-icon-1">
                        <i class='bx bxs-briefcase'></i>
                    </div>
                    <div class="content">
                        <h5 class="title-box fs-15 mt-2">Total Project</h5>
                        <div class="themesflat-counter fs-14 font-wb color-1">
                            <span class="number" data-from="0" data-to="1225" data-speed="2500" data-inviewport="yes">1225</span>
                        </div>
                    </div>
                </div>
                <div class="icon-box bg-color-2">
                    <div class="icon bg-icon-2">
                        <i class='bx bx-task'></i>
                    </div>
                    <div class="content click-c">
                        <h5 class="title-box fs-15 mt-2">Running Proposal</h5>
                        <div class="themesflat-counter fs-14 font-wb color-2">
                            <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">154 +</span>
                        </div>
                    </div>

                </div>
                <div class="icon-box bg-color-3">
                    <div class="icon bg-icon-3">
                        <i class='bx bx-dollar'></i>
                    </div>
                    <div class="content click-c">
                        <h5 class="title-box fs-15 mt-2">Total Budget</h5>
                        <div class="themesflat-counter fs-14 font-wb color-3">
                            <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">Rp 230.0000.000</span>
                        </div>
                    </div>

                </div>
                <div class="icon-box bg-color-5">
                    <div class="icon bg-icon-5">
                        <i class='bx bx-task color-white'></i>
                    </div>
                    <div class="content click-c">
                        <h5 class="title-box fs-15 mt-2">Complete Project</h5>
                        <div class="themesflat-counter fs-14 font-wb color-4">
                            <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">120 +</span>
                        </div>
                    </div>

                </div>
            </div>
            <div class="box">
                <div class="box-body pb-30">
                    <div class="row">
                        <div class="col-md-12 col-xl-10 mb-0">
                            <div class="row">
                                <div class="col-md-12 col-xl-4 mb-0">
                                    <div class="form-group"> <label class="form-label">From:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class='bx bx-calendar'></i> </div>
                                            </div><input class="form-control fc-datepicker" placeholder="DD-MM-YYYY" type="text"> </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-xl-4 mb-0">
                                    <div class="form-group"> <label class="form-label">To:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text"><i class='bx bx-calendar'></i> </div>
                                            </div><input class="form-control fc-datepicker" placeholder="DD-MM-YYYY" type="text"> </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-xl-4 mb-0">
                                    <div class="form-group"> <label class="form-label">Select Status:</label> <select name="attendance" class="form-control custom-select select2 select2-hidden-accessible" data-placeholder="Select Priority" tabindex="-1" aria-hidden="true"
                                            data-select2-id="select2-data-16-akyu"><option label="Select Priority" data-select2-id="select2-data-18-ezae"></option> <option value="1">Proposal</option> <option value="2">Ongoing</option> <option value="3">Complete</option> </select>
                                        <span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="select2-data-17-6y8j" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-attendance-ws-container" aria-controls="select2-attendance-ws-container"><span class="select2-selection__rendered" id="select2-attendance-ws-container" role="textbox" aria-readonly="true" title="Select Priority"></span>
                                        <span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span>
                                        </span>
                                        </span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-xl-2 mb-0">
                            <div class="form-group mt-32"> <a href="#" class="btn bg-primary btn-block color-white">Search</a> </div>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <div id="task-profile_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer" id="task-profile" role="grid">
                                        <thead>
                                            <tr class="top">
                                                <th class="border-bottom-0 text-center sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 26.6562px;">No</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Title Project</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Code Project</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Project Manager</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 87.9844px;">Start Project</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 87.9844px;">Date Report</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 71.875px;">Contract Value</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Status</th>
                                                <th class="border-bottom-0 sorting_disabled fs-14 font-w500" rowspan="1" colspan="1" style="width: 145.391px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="odd">
                                                <td class="text-center">1</td>
                                                <td>
                                                    <a href="information-project" class="d-flex "> <span>Analisa GTCP dan Vibration Pagardewa</span> </a>
                                                </td>
                                                <td>NK-P-230703</td>
                                                <td>Jecky Leofrima</td>
                                                <td>01-01-2023</td>
                                                <td>16-06-2021</td>
                                                <td>Rp 235.000.000,00</td>
                                                <td><span class="badge bg-icon-5 ">Project</span><span class="badge badge-warning m-1">On Going</span></td>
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
                                                <td class="text-center">2</td>
                                                <td>
                                                    <a href="information-project" class="d-flex "> <span>Blanket Engineering Kilang Pertamina Internasional (KPI)</span> </a>
                                                </td>
                                                <td>NK-P-221004</td>
                                                <td>Dito Nandian</td>
                                                <td>01-01-2023</td>
                                                <td>16-06-2021</td>
                                                <td>Rp 235.000.000,00</td>
                                                <td><span class="badge bg-icon-1">Proposal</span><span class="badge badge-success m-1">Completed</span></td>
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
                                                <td class="text-center">3</td>
                                                <td>
                                                    <a href="information-project" class="d-flex "> <span>Blanket Engineering Pertagas</span> </a>
                                                </td>
                                                <td>K-P-210806</td>
                                                <td>Muharrir</td>
                                                <td>31-08-2022</td>
                                                <td>16-09-2023</td>
                                                <td>Rp 235.000.000,00</td>
                                                <td>Project: <span class="badge badge-primary">Ongoing</span></td>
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
                            <div class="row">
                                <div class="col-sm-12 col-md-5">
                                    <div class="dataTables_info" id="task-profile_info" role="status" aria-live="polite">Showing 1 to 8 of 8 entries</div>
                                </div>
                                <div class="col-sm-12 col-md-7">
                                    <div class="dataTables_paginate paging_simple_numbers" id="task-profile_paginate">
                                        <ul class="pagination">
                                            <li class="paginate_button page-item previous disabled" id="task-profile_previous"><a href="#" aria-controls="task-profile" data-dt-idx="0" tabindex="0" class="page-link">Previous</a></li>
                                            <li class="paginate_button page-item "><a href="#" aria-controls="task-profile" data-dt-idx="1" tabindex="0" class="page-link">01</a></li>
                                            <li class="paginate_button page-item active"><a href="#" aria-controls="task-profile" data-dt-idx="1" tabindex="0" class="page-link">02</a></li>
                                            <li class="paginate_button page-item "><a href="#" aria-controls="task-profile" data-dt-idx="1" tabindex="0" class="page-link">03</a></li>
                                            <li class="paginate_button page-item next disabled" id="task-profile_next"><a href="#" aria-controls="task-profile" data-dt-idx="2" tabindex="0" class="page-link">Next</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-3 col-xl-12">
            <div class="box user-pro-list overflow-hidden mb-30">
                <div class="box-body">
                    <div class="user-pic text-center">
                        <div class="avatar ">
                            <img src="./images/profile/user-profile.png" alt="">
                            <div class="pulse-css"></div>
                        </div>
                        <div class="pro-user mt-40">
                            <h5 class="pro-user-username text-dark mb-1 fs-15">Agustin Leo kapmas</h5>
                            <h6 class="pro-user-desc text-muted fs-14">leo.kapmas@pt-sena.co.id</h6>
                            <div class="star-ratings start-ratings-main mb-10 clearfix">
                                <div class="stars stars-example-fontawesome star-sm">
                                    <div class="br-wrapper br-theme-fontawesome-stars">
                                        <select id="example-fontawesome" name="rating" style="display: none;"><option value="1">1</option> <option value="2">2</option> <option value="3">3</option> <option value="4" selected="">4</option> <option value="5">5</option> </select>
                                        <!-- <div class="br-widget">
                                            <a href="#" data-rating-value="1" data-rating-text="1" class="br-selected"></a>
                                            <a href="#" data-rating-value="2" data-rating-text="2" class="br-selected"></a>
                                            <a href="#" data-rating-value="3" data-rating-text="3" class="br-selected"></a>
                                            <a href="#" data-rating-value="4" data-rating-text="4" class="br-selected br-current"></a>
                                            <a href="#" data-rating-value="5" data-rating-text="5"></a>
                                        </div> -->
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="box-body pt-19">
                    <div class="row">
                        <div class="col-6 text-center mb-0 pd-0">
                            <div class="icon-box">
                                <i class='bx bxs-briefcase'></i>
                            </div>

                            <h5 class="fs-14 font-w400 mb-0">Total Project</h5>
                            <h5 class="mb-2"> <span class="fs-14 font-w600 ">55 +</span> </h5>
                        </div>
                        <div class="col-6  text-center mb-0 pd-0">
                            <div class="icon-box">
                                <i class='bx bxs-shopping-bags'></i>
                            </div>

                            <h5 class="fs-14 font-w400 mb-0">Total Task</h5>
                            <h5 class="mb-2"> <span class="fs-14 font-w600">35 +</span> </h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box left-dot pt-39 mb-30">
                <div class="box-header  border-0 ">
                    <div class="box-title fs-20 font-w600">Basic Info</div>
                </div>
                <div class="box-body pt-16 user-profile">
                    <div class="table-responsive">
                        <table class="table mb-0 mw-100 color-span">
                            <tbody>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Employee ID</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">#365900</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Designation</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">Sr. Designer</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Department</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">Engineering</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Phone Number</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">+11 05986 2359 03</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Status</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="badge badge-success">Active</span> </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-12">
            <div class="box">
                <div class="box-body pb-30">
                    <div class="row">
                        <div class="col-md-12 col-xl-10 mb-0">
                            <div class="row">
                                <div class="col-md-12 col-xl-8 mb-0">
                                    <label class="form-label">Years 2023</label>
                                </div>
                                <div class="col-md-12 col-xl-4  ml-5 mb-0">
                                    <div class="form-group"> <a href="#" class="btn bg-primary btn-block color-white">Save</a> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <div id="task-profile_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer" id="task-profile" role="grid">
                                        <thead>
                                            <tr class="top">
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Description</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Total Man-hrs</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jan</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 87.9844px;">Feb</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 87.9844px;">Mar</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 71.875px;">Apr</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Mei</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Jun</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Jul</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Aug</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Sep</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Oct</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Nov</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Dec</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="odd">
                                                <td>
                                                    <a href="information-project" class="d-flex "> <span>Total Available Mhrs</span> </a>
                                                </td>
                                                <td style="width: 490.312px;">0.00 hrs</td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                                <td style="width: 490.312px;"><input class="form-control" value="" type="text"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- APP JS -->
<script src="template/js/main.js"></script>
<script src="template/js/dashboard.js"></script>
<script src="template/js/shortcode.js"></script>
<script src="template/js/pages/dashboard.js"></script>
@endsection