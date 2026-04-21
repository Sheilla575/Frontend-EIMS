@extends('layouts.index')
@section('main')
<div class="main-content dashboard">
    <div class="row">
        <div class="col-3 col-xl-12">
            <div class="box user-pro-list overflow-hidden mb-30">
                <div class="box-body">
                    <div class="user-pic text-center">
                        <div class="avatar ">
                            <img src="template/images/profile/user-profile.png" alt="">
                            <div class="pulse-css"></div>
                        </div>
                        <div class="pro-user mt-40">
                            <h5 class="pro-user-username text-dark mb-1 fs-15">Helena Zahangir</h5>
                            <h6 class="pro-user-desc text-muted fs-14">helena.rzahan@mail.com</h6>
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
        </div>
        <div class="col-6 col-xl-12">
            <div class="box left-dot pt-39 mb-30">
                <div class="box-header  border-0 ">
                    <div class="box-title fs-20 font-w600">Data Project</div>
                </div>
                <div class="box-body pt-16 user-profile">
                    <div class="table-responsive">
                        <table class="table mb-0 mw-100 color-span">
                            <tbody>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Code Project</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">#365900</span> </td>
                                    <td class="py-2 px-0"> <span class="w-50">PRoject Namae</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">Jargas</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Clinet</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">PHR</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Report Nomber</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">#Apr23</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Start Project</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">25 - 12 - 2022</span> </td>
                                    <td class="py-2 px-0"> <span class="w-50">End Project</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">25 - 12 - 2023</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Project Duration</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">270 days</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Status</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="badge badge-success">Progress</span> </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-12">
            <div class="box">
                <div class="box-header">
                    <div class="me-auto">
                        <h4 class="card-title mb-6">Monthly Report</h4>
                        <p class="mb-0 fs-14 mt-9 ">March - Report</p>
                    </div>
                </div>
                <div class="box-body pt-20">
                    <div class="themesflat-carousel-box data-effect has-bullets bullet-circle bullet24 clearfix" data-gap="30" data-column="4" data-column2="2" data-column3="1" data-auto="true">
                        <div class="box box-carousel"> 
                                <div class="card-top">
                                    <div class="sm-f-wrap d-flex">
                                        <a href="project-details.html" class="h5 t-title"></a>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown" aria-expanded="false">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M12 6C12.5523 6 13 5.55228 13 5C13 4.44772 12.5523 4 12 4C11.4477 4 11 4.44772 11 5C11 5.55228 11.4477 6 12 6Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M12 20C12.5523 20 13 19.5523 13 19C13 18.4477 12.5523 18 12 18C11.4477 18 11 18.4477 11 19C11 19.5523 11.4477 20 12 20Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                    </div>

                                </div>
                                <div class="card-center">
                                    <h6 class="font-w400 fs-16">Done: 3/5</h6>
                                    <div class="progress skill-progress mb-23" style="height:7px; width: 100%;">
                                        <div class="progress-bar bg-primary progress-animated" style="width: 50%; height:7px;" role="progressbar">
                                        </div>
                                    </div>
                                    <div class="card-body">
                                    <div class="table-responsive">
                                <div id="task-profile_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <!-- Project initial information -->
                                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer" id="task-profile" role="grid">
                                                <thead>
                                                    <tr class="top">
                                                        <th class="border-bottom-0 text-center sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 26.6562px;">Item</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Apr</th> 
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">May</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jun</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jul</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Aug</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Sep</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Oct</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Nov</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Dec</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Contract Value</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Budgeting Plan PMP</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Budget at Completion (BAC)</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Operating Expenditure (OPEX)</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Gross Profit PMP</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>% Margin PMPP</span> </a>
                                                        </td>
                                                        <td>0 %</td>
                                                        <td>0 %</td>
                                                        <td>0 %</td>
                                                        <td>0 %</td>
                                                        <td>0 %</td>
                                                        <td>0 %</td>
                                                        <td>0 %</td>
                                                        <td>0 %</td>
                                                        <td>0 %</td>
                                                    </tr>

                                                    <tr class="odd">
                                                        <td class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="10" style="width: 87.312px;"><h4>Progress</h4></td>
                                                    </tr>
                                                
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Planned Progress</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Actual Progress</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="10" style="width: 87.312px;"><h4>Earning</h4></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Planned Earning</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Actual Earning</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="10" style="width: 87.312px;"><h4>Cost</h4></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Planned Cost</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Actual Cost</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="10" style="width: 87.312px;"><h4>Income</h4></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Plan Income</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Cumulative Planned Cost </span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Actual Income </span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Cumulative Actual Income</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="10" style="width: 87.312px;"><h4>Third Party</h4></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Party 1</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Party 1 Cum. Cost</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Party 1</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Party 1 Cum. Cost</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="10" style="width: 87.312px;"><h4>Value</h4></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Planned Value (PV)</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Cum. Planned Value (CPV)</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Earned Value (EV)</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Cum. Earned Value (CEV)</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="10" style="width: 87.312px;"><h4>Man-hrs</h4></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Man - hrs total Plan</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Planned Man-hrs</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Cum. Planned Man-hrs</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Actual Man-hrs</span> </a>
                                                        </td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                        <td><input class="form-control" value="" type="text"></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Cum. Actual Man-hrs</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Earned Man-hrs</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Cum. Earned Man-hrs</span> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd mt-3">
                                                        <td>
                                                            <a href="#" class="d-flex "> <h6>CPI</h6> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <h6>SPI</h6> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td>
                                                            <a href="#" class="d-flex "> <h6>EAC</h6> </a>
                                                        </td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
                                                        <td>0,00</td>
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
                                            <div class="gr-btn mt-15"> 
                                                <a href="addmonthlyreport" class="btn btn-danger btn-lg mr-15 fs-16">Back</a> 
                                                <a href="inputFmonthreport" class="btn btn-primary btn-lg fs-16" onclick="not1()">Next</a> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <!-- /.themesflat-carousel -->
                </div>
            </div>
        </div>
    </div>

</div>
@endsection