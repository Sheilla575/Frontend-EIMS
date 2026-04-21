@extends('layouts.index')
@section('main')
<div class="main-content client project">
    <div class="row">
    <div class="row">
        <div class="col-9 col-xl-7 col-md-8 col-sm-12">
            <div class="box card-box">
                <div class="icon-box bg-color-6 d-block">

                    <div class="content text-center color-6">
                        <h5 class="title-box fs-17 font-w500">Total Project</h5>
                        <div class="themesflat-counter fs-18 font-wb">
                            <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">1225 +</span>
                        </div>
                    </div>
                </div>
                <div class="icon-box bg-color-7 d-block">

                    <div class="content text-center color-7">
                        <h5 class="title-box fs-17 font-w500">Pending Project</h5>
                        <div class="themesflat-counter fs-18 font-wb">
                            <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">75 +</span>
                        </div>
                    </div>
                </div>
                <div class="icon-box bg-color-8 d-block">

                    <div class="content text-center color-8">
                        <h5 class="title-box fs-17 font-w500">On Going project</h5>
                        <div class="themesflat-counter fs-18 font-wb">
                            <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">1225 +</span>
                        </div>
                    </div>
                </div>
                <div class="icon-box bg-color-9 d-block">

                    <div class="content text-center color-9">
                        <h5 class="title-box fs-17 font-w500">Complete Project</h5>
                        <div class="themesflat-counter fs-18 font-wb">
                            <span class="number" data-from="0" data-to="309" data-speed="2500" data-inviewport="yes">2536 +</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-3 col-xl-5 col-md-4 col-sm-12">
            <div class="box h-100 d-flex align-items-center">
                <a class="create d-flex bg-primary justify-content-center" href="new-project.html">
                    <div class="icon color-white pt-4 pr-8">
                    </div>
                    <div class="content">
                        <h5 class="color-white">Summary</h5>
                    </div>
                </a>
            </div>
        </div>
    </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="box f-height">
                <!-- CUSTOMERS CHART -->
                <div class="box f-height">
                    <div class="box-header d-flex justify-content-between mb-wrap">
                        <h3 class="mt-9 ml-5">Monthly Report Maret</h3>
                    </div>
                    <div class="box-body pt-20">
                        <div id="customer-chart"></div>
                    </div>
                </div>
                <!-- END CUSTOMERS CHART -->
            </div>
        </div>
        <div class="col-12 col-xl-12">
            <div class="box pd-0">
                <div class="tab-menu-heading hremp-tabs p-0 ">
                    <div class="tabs-menu1">
                        <!-- Tabs -->
                        <ul class="nav panel-tabs w-100 d-flex justify-content-between">
                            <!-- <li class=""><a href="#tab5" class="" data-bs-toggle="tab">Overview</a></li> -->
                            <li><a href="#tab6" data-bs-toggle="tab" class="active">Detail</a></li>
                            <li><a href="#tab7" data-bs-toggle="tab">Progress</a></li>
                            <li><a href="#tab8" data-bs-toggle="tab">Earning</a></li>
                            <li><a href="#tab9" data-bs-toggle="tab">Cost</a></li>
                            <li><a href="#tab10" data-bs-toggle="tab">Income</a></li>
                            <li><a href="#tab11" data-bs-toggle="tab">Third Part</a></li>
                            <li><a href="#tab5" data-bs-toggle="tab">Month Activity</a></li>
                            <li><a href="#tab12" data-bs-toggle="tab">Next month Activity</a></li>
                            <li><a href="#tab12" data-bs-toggle="tab">Risk</a></li>
                            <li><a href="#tab12" data-bs-toggle="tab">Mitigation</a></li>
                            <li><a href="#tab12" data-bs-toggle="tab">Milestone</a></li>
                            <li><a href="#tab12" data-bs-toggle="tab">Note</a></li>
                        </ul>
                    </div>
                </div>

                <div class="panel-body tabs-menu-body hremp-tabs1 p-0">
                    <div class="tab-content">
                        <div class="tab-pane " id="tab5">
                            <div class="box-body pl-15 pr-15 pb-20 pr-0">
                                <h5 class="mb-10 mt-32 font-w600 fs-18 line-h18">About</h5>
                                <p class="fs-15 line-h18 mb-22">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are
                                    going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. There are many variations of passages of Lorem Ipsum available, but the majority have
                                    suffered alteration in some form.</p>
                                <p class="fs-15 line-h18 mb-22">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                                <p class="fs-15 line-h18 mb-22">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are
                                    going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                                <p class="fs-15 line-h18 mb-22">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are
                                    going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. There are many variations of passages of Lorem Ipsum available, but the majority have
                                    suffered alteration in some form.</p>
                            </div>
                        </div>
                        <div class="tab-pane active" id="tab6">
                            <div class="box-body pl-15 pr-15 pb-20 table-responsive activity mt-10">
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
                        <div class="tab-pane" id="tab7">
                            <div class="col-12 col-sm-12">
                                <div class="box">
                                    <div class="box-header">
                                        <div class="me-auto">
                                            <h4 class="card-title">Example</h4>
                                            <p>Lorem ipsum dolor sit amet</p>
                                        </div>
                                    </div>
                                    <div class="box-body pt-0">
                                        <div class="row">
                                            <div class="col-6 col-xl-12 w-sm-100 mb-0">
                                                <ul class="box-list mt-26 pr-67">
                                                    <li><span class="bg-blue square"></span>Web Design<span>25%</span></li>
                                                    <li><span class="bg-success square"></span>UX/UI Design<span>18%</span></li>
                                                    <li><span class="bg-warning square"></span>Graphics Design<span>17%</span></li>
                                                    <li><span class="bg-blue square"></span>Motion Design<span>12.50%</span></li>
                                                </ul>
                                            </div>
                                            <div class="col-6 col-xl-12 w-sm-100 mb-0">
                                                <!-- <canvas id="doughnut-chart" width="240" height="240"></canvas> -->
                                                <div class="canvas-container">
                                                    <canvas id="chartjs-progress" class="chartjs" width="100" height="100"></canvas>
                                                    <div class="data-progress">
                                                        <div data-percent="25" data-color="#3C21F7" data-label="Web Design"></div>
                                                        <div data-percent="18" data-color="#00BC8B" data-label="UX/UI Design"></div>
                                                        <div data-percent="17" data-color="#FFB800" data-label="Graphics Design"></div>
                                                        <div data-percent="12.5" data-color="#00ECCC" data-label="Motion Design"></div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-xl-12 w-sm-100 mb-0">
                                                <div class="box ">
                                                    <div class="box-header  pt-0">
                                                        <div class="me-auto">
                                                            <h4 class="card-title mb-0 fs-22"></h4>

                                                        </div>
                                                    </div>
                                                    <div class="box-body pb-0 table-responsive activity mt-18">
                                                        <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                                            <thead>
                                                                <tr class="top">
                                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;"></th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Aprl</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Mei</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Jun</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Jul</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr class="chart-data">
                                                                    <td>
                                                                        <a href="#" class="d-flex " data-label="Planned Progress"> <span>Plan Progress</span> </a>
                                                                    </td>
                                                                    <td data-percent="10">10</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr class="odd">
                                                                    <td>
                                                                        <a href="#" class="d-flex "> <span>Cum Plan Progress</span> </a>
                                                                    </td>
                                                                    <td>4.194.366.000</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr class="odd">
                                                                    <td>
                                                                        <a href="#" class="d-flex "> <span>Actual Progress</span> </a>
                                                                    </td>
                                                                    <td>12%</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr class="odd">
                                                                    <td>
                                                                        <a href="#" class="d-flex "> <span>Cum Actual Progress</span> </a>
                                                                    </td>
                                                                    <td>12%</td>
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
                            </div>
                        </div>
                        <div class="tab-pane" id="tab8">
                            <div class="col-12 col-sm-12">
                                    <div class="box">
                                        <div class="box-header">
                                            <div class="me-auto">
                                                <h4 class="card-title">Example</h4>
                                                <p>Lorem ipsum dolor sit amet</p>
                                            </div>
                                        </div>
                                        <div class="box-body pt-0">
                                            <div class="row">
                                                <div class="col-3 col-xl-12 w-sm-100 mb-0">
                                                    <ul class="box-list mt-26 pr-67">
                                                        <li><span class="bg-blue square"></span>Web Design<span>25%</span></li>
                                                        <li><span class="bg-success square"></span>UX/UI Design<span>18%</span></li>
                                                        <li><span class="bg-warning square"></span>Graphics Design<span>17%</span></li>
                                                        <li><span class="bg-blue square"></span>Motion Design<span>12.50%</span></li>
                                                        <li><span class="bg-success square"></span>Brand Identity<span>12.50%</span></li>
                                                        <li><span class="bg-warning square"></span>Others<span>12.50%</span></li>
                                                    </ul>
                                                </div>
                                                <div class="col-3 col-xl-12 w-sm-100 mb-0">
                                                    <!-- <canvas id="doughnut-chart" width="240" height="240"></canvas> -->
                                                    <div class="canvas-container">
                                                        <canvas id="chartjs-4" class="chartjs" width="100" height="100"></canvas>
                                                        <div class="chart-data">
                                                            <div data-percent="25" data-color="#3C21F7" data-label="Web Design"></div>
                                                            <div data-percent="18" data-color="#00BC8B" data-label="UX/UI Design"></div>
                                                            <div data-percent="17" data-color="#FFB800" data-label="Graphics Design"></div>
                                                            <div data-percent="12.5" data-color="#00ECCC" data-label="Motion Design"></div>
                                                            <div data-percent="12.5" data-color="#EF7F5A" data-label="Brand Identity"></div>
                                                            <div data-percent="12.5" data-color="#5D45FB" data-label="Others"></div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-6 col-xl-12 w-sm-100 mb-0">
                                                    <div class="box ">
                                                        <div class="box-header  pt-0">
                                                            <div class="me-auto">
                                                                <h4 class="card-title mb-0 fs-22"></h4>

                                                            </div>
                                                        </div>
                                                        <div class="box-body pb-0 table-responsive activity mt-18">
                                                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                                                <thead>
                                                                    <tr class="top">
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;"></th>
                                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Aprl</th>
                                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Mei</th>
                                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Jun</th>
                                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Jul</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr class="odd">
                                                                        <td>
                                                                            <a href="#" class="d-flex "> <span>Plan Progress</span> </a>
                                                                        </td>
                                                                        <td>4.194.366.000</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr class="odd">
                                                                        <td>
                                                                            <a href="#" class="d-flex "> <span>Cum Plan Progress</span> </a>
                                                                        </td>
                                                                        <td>4.194.366.000</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr class="odd">
                                                                        <td>
                                                                            <a href="#" class="d-flex "> <span>Actual Progress</span> </a>
                                                                        </td>
                                                                        <td>12%</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr class="odd">
                                                                        <td>
                                                                            <a href="#" class="d-flex "> <span>Cum Actual Progress</span> </a>
                                                                        </td>
                                                                        <td>12%</td>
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
                                </div>
                            </div>
                        <div class="tab-pane" id="tab9">
                            <div class="col-12 col-sm-12">
                                    <div class="box">
                                        <div class="box-header">
                                            <div class="me-auto">
                                                <h4 class="card-title">Example</h4>
                                                <p>Lorem ipsum dolor sit amet</p>
                                            </div>
                                        </div>
                                        <div class="box-body pt-0">
                                            <div class="row">
                                                <div class="col-3 col-xl-12 w-sm-100 mb-0">
                                                    <ul class="box-list mt-26 pr-67">
                                                        <li><span class="bg-blue square"></span>Web Design<span>25%</span></li>
                                                        <li><span class="bg-success square"></span>UX/UI Design<span>18%</span></li>
                                                        <li><span class="bg-warning square"></span>Graphics Design<span>17%</span></li>
                                                        <li><span class="bg-blue square"></span>Motion Design<span>12.50%</span></li>
                                                        <li><span class="bg-success square"></span>Brand Identity<span>12.50%</span></li>
                                                        <li><span class="bg-warning square"></span>Others<span>12.50%</span></li>
                                                    </ul>
                                                </div>
                                                <div class="col-3 col-xl-12 w-sm-100 mb-0">
                                                    <!-- <canvas id="doughnut-chart" width="240" height="240"></canvas> -->
                                                    <div class="canvas-container">
                                                        <canvas id="chartjs-4" class="chartjs" width="100" height="100"></canvas>
                                                        <div class="chart-data">
                                                            <div data-percent="25" data-color="#3C21F7" data-label="Web Design"></div>
                                                            <div data-percent="18" data-color="#00BC8B" data-label="UX/UI Design"></div>
                                                            <div data-percent="17" data-color="#FFB800" data-label="Graphics Design"></div>
                                                            <div data-percent="12.5" data-color="#00ECCC" data-label="Motion Design"></div>
                                                            <div data-percent="12.5" data-color="#EF7F5A" data-label="Brand Identity"></div>
                                                            <div data-percent="12.5" data-color="#5D45FB" data-label="Others"></div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-6 col-xl-12 w-sm-100 mb-0">
                                                    <div class="box ">
                                                        <div class="box-header  pt-0">
                                                            <div class="me-auto">
                                                                <h4 class="card-title mb-0 fs-22"></h4>

                                                            </div>
                                                        </div>
                                                        <div class="box-body pb-0 table-responsive activity mt-18">
                                                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                                                <thead>
                                                                    <tr class="top">
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;"></th>
                                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Aprl</th>
                                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Mei</th>
                                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Jun</th>
                                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Jul</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr class="odd">
                                                                        <td>
                                                                            <a href="#" class="d-flex "> <span>Plan Progress</span> </a>
                                                                        </td>
                                                                        <td>4.194.366.000</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr class="odd">
                                                                        <td>
                                                                            <a href="#" class="d-flex "> <span>Cum Plan Progress</span> </a>
                                                                        </td>
                                                                        <td>4.194.366.000</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr class="odd">
                                                                        <td>
                                                                            <a href="#" class="d-flex "> <span>Actual Progress</span> </a>
                                                                        </td>
                                                                        <td>12%</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr class="odd">
                                                                        <td>
                                                                            <a href="#" class="d-flex "> <span>Cum Actual Progress</span> </a>
                                                                        </td>
                                                                        <td>12%</td>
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
                                </div>
                            </div>
                        <div class="tab-pane" id="tab10">
                            <div class="box-body">
                                <div class="table-responsive"> <a href="#" class="btn btn-primary btn-tableview">Upload Files</a>
                                    <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="files-tables">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0 text-center w-5">No</th>
                                                <th class="border-bottom-0">File Name</th>
                                                <th class="border-bottom-0">Upload By</th>
                                                <th class="border-bottom-0">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">1</td>
                                                <td> <a href="#" class="font-weight-semibold fs-14 mt-5">document.pdf<span class="text-muted ms-2">(23 KB)</span></a>
                                                    <div class="clearfix"></div> <small class="text-muted">2 hours ago</small> </td>
                                                <td>Client</td>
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
                                            <tr>
                                                <td class="text-center">2</td>
                                                <td> <a href="#" class="font-weight-semibold fs-14 mt-5">image.jpg<span class="text-muted ms-2">(2.67 KB)</span></a>
                                                    <div class="clearfix"></div> <small class="text-muted">1 day ago</small> </td>
                                                <td>Admin</td>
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
                                            <tr>
                                                <td class="text-center">4</td>
                                                <td> <a href="#" class="font-weight-semibold fs-14 mt-5">file.zip<span class="text-muted ms-2">(798.16MB)</span></a>
                                                    <div class="clearfix"></div> <small class="text-muted">2 days ago</small> </td>
                                                <td>Admin</td>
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
                                            <tr>
                                                <td class="text-center">5</td>
                                                <td> <a href="#" class="font-weight-semibold fs-14 mt-5">Project<span class="text-muted ms-2">(578.6MB)</span></a>
                                                    <div class="clearfix"></div> <small class="text-muted">1 day ago</small> </td>
                                                <td>Team Lead</td>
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
                                            <tr>
                                                <td class="text-center">6</td>
                                                <td> <a href="#" class="font-weight-semibold fs-14 mt-5">text.doc<span class="text-muted ms-2">(5.6MB)</span></a>
                                                    <div class="clearfix"></div> <small class="text-muted">3 days ago</small> </td>
                                                <td>Team</td>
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
                                            <tr>
                                                <td class="text-center">7</td>
                                                <td> <a href="#" class="font-weight-semibold fs-14 mt-5">custom.js<span class="text-muted ms-2">(15 KB)</span></a>
                                                    <div class="clearfix"></div> <small class="text-muted">1 week ago</small> </td>
                                                <td>Team Lead</td>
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
                        <div class="tab-pane" id="tab11">
                            <div class="box-body"> <a href="#" class="btn btn-primary btn-tableview">Add Ticket</a>
                                <div class="table-responsive">
                                    <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="ticket-tables">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom-0">TicketID</th>
                                                <th class="border-bottom-0">Title</th>
                                                <th class="border-bottom-0">Category</th>
                                                <th class="border-bottom-0">Assigned To</th>
                                                <th class="border-bottom-0">Status</th>
                                                <th class="border-bottom-0">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>#Ticket-01</td>
                                                <td> <a href="#">Sed ut perspiciatis unde omnis iste natus</a> </td>
                                                <td>Support</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/1.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Faith Harris</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-primary">New</span></td>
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
                                            <tr>
                                                <td>#Ticket-02</td>
                                                <td> <a href="#">Sed ut perspiciatis unde omnis iste natus</a> </td>
                                                <td>Services</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/2.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Austin Bell</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-success">Closed</span></td>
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
                                            <tr>
                                                <td>#Ticket-03</td>
                                                <td> <a href="#">Sed ut perspiciatis unde omnis iste natus</a> </td>
                                                <td>Customization</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/3.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Maria Bower</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-orange">Open</span></td>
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
                                            <tr>
                                                <td>#Ticket-04</td>
                                                <td> <a href="#">Excepteur sint occaecat cupidatat</a> </td>
                                                <td>Support</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/4.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Peter Hill</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-success">Closed</span></td>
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
                                            <tr>
                                                <td>#Ticket-05</td>
                                                <td> <a href="#">Et harum quidem rerum facilis</a> </td>
                                                <td>Services</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/5.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Victoria Lyman</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-success">Closed</span></td>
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
                                            <tr>
                                                <td>#Ticket-06</td>
                                                <td> <a href="#">Ut aut reiciendis voluptatibus</a> </td>
                                                <td>Customization</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/6.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Adam Quinn</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-success">Closed</span></td>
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
                                            <tr>
                                                <td>#Ticket-07</td>
                                                <td> <a href="#">Maiores alias consequatur aut</a> </td>
                                                <td>Support</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/7.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Melanie Coleman</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-primary">New</span></td>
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
                                            <tr>
                                                <td>#Ticket-08</td>
                                                <td> <a href="#">Quis autem vel eum iure</a> </td>
                                                <td>Support</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/8.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Melanie Coleman</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-orange">Open</span></td>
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
                                            <tr>
                                                <td>#Ticket-09</td>
                                                <td> <a href="#">Quis autem vel eum iure</a> </td>
                                                <td>Support</td>
                                                <td>
                                                    <div class="d-flex"> <span class="avatar avatar brround me-3" style="background-image: url(./images/client/9.png)"></span>
                                                        <div class="me-3 mt-0 mt-sm-2 d-block">
                                                            <h6 class="mb-1 fs-14">Melanie Coleman</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge badge-orange">Open</span></td>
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
                        <div class="tab-pane" id="tab12">
                            <div class="box">
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-20">
                                            <div class="form-group"> <label class="form-label">Title</label> <input class="form-control" placeholder="text"> </div>
                                        </div>
                                        <div class="form-group mb-20"> <label class="form-label">Description:</label>
                                            <textarea class="form-control" name="text" cols="30" rows="10"></textarea>
                                        </div>

                                    </div>

                                </div>
                                <div class="gr-btn"> <a href="#" class="btn btn-primary btn-lg" onclick="not1()">Submit</a> </div>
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