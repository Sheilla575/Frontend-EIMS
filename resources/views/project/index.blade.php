@extends('layouts.index')
@section('main')
<div class="main-content client project">
    <div class="row">
        <div class="col-12">
            <div class="box project">
                <div class="box-header">
                    <h4 class="box-title">Here will be full project name</h4>
                    <div class="box-right d-flex">
                        <a class="btn mr-5" href="#">Detail Client</a> 
                        <a class="btn ml-5" href="project-details.html">Update</a>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="box-body d-flex justify-content-between pb-0">
                    <div class="team-name">
                        <a href="#" class="team">
                            <div class="icon"><i class="fas fa-tags"></i></div>
                            <h5>Project Manager</h5>
                        </a>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="box-body content">
                    <h4 class="title">Project Description</h4>
                    <div class="table-responsive">
                        <table class="table mb-0 mw-100 color-span">
                            <tbody>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Code Project</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">#365900</span> </td>
                                    <td class="py-2 px-0"> <span class="w-50">Client</span></td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">PHR</span> </td>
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
                                    <td class="py-2 px-0"> <span class="w-50">Status</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="badge badge-success">Progress</span> </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h6 class="mt-30">Proin rutrum ipsum quis sem faucibus, in elementum mi dignissim.</h6>
                    <p class="mt-32 fs-18">Cras eu elit congue, placerat dui ut, tincidunt nisl. Nulla leo elit, pharetra bibendum justo quis, cursus consectetur erat. Sed nec posuere turpis. Maecenas nec bibendum purus. Nulla fringilla, lorem iaculis iaculis fermentum,
                        ligula nibh mollis ipsum, et scelerisque risus ante eu sem. Phasellus ac sagittis nisi. Suspendisse potenti. Nunc volutpat dui ipsum. Suspendisse potenti.</p>
                    
                    <div class="divider"></div>
                    <div class="mt-5">
                        <h4 class="title text-center">Budget Plan Project</h4>
                        <div class="row">
                            <div class="col-4 col-md-12">
                                <div class="box-body pb-0 table-responsive activity mt-18">
                                    <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                        <thead>
                                            <tr class="top">
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;">Project Initial Information </th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">Budgeting Planing</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">%CV</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Contract Value </span> </a>
                                                </td>
                                                <td>4.194.366.000</td>
                                                <td></td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Project Budget (A+B)</span> </a>
                                                </td>
                                                <td>4.194.366.000</td>
                                                <td></td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Gross Profit</span> </a>
                                                </td>
                                                <td>802.615.366</td>
                                                <td>12 %</td>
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
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 84.8281px;"></th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  175.9688px;">Budgeting Planing</th>
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  175.9688px;">CV%</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Budget at Completion</span> </a>
                                                </td>
                                                <td>10.000.000</td>
                                                <td>64%</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Biaya personil</span> </a>
                                                </td>
                                                 <td>6.000.000</td>
                                                <td>43%</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex ">  <span class="ml-10">Personil Project Hired</span> </a>
                                                </td>
                                                <td>2.000.000</td>
                                                <td>23%</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex ">  <span class="ml-10">Personil PB 84*</span> </a>
                                                </td>
                                                 <td>2.000.000</td>
                                                <td>23%</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex ">  <span class="ml-10">Personel Head Office (HO) Matirx</span> </a>
                                                </td>
                                                 <td>2.000.000</td>
                                                <td>23%</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Beban Pihak Ketiga</span> </a>
                                                </td>
                                                <td>-</td>
                                                <td>-</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Biaya Tidak Langsung</span> </a>
                                                </td>
                                                 <td>2.000.000</td>
                                                <td>23%</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Contigency</span> </a>
                                                </td>
                                                 <td>2.000.000</td>
                                                <td>23%</td>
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
                                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width:  87.9844px;">%CV</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex"> <span>Biaya Operational</span> </a>
                                                </td>
                                                <td>194.255.000</td>
                                                <td>36%</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "> <span>Biaya Operational (Opex)</span> </a>
                                                </td>
                                                <td>194.000.000</td>
                                                <td>32%</td>
                                            </tr>
                                            <tr class="odd">
                                                <td>
                                                    <a href="#" class="d-flex "><span>Biaya Investment & Software</span> </a>
                                                </td>
                                                <td>4.255.000</td>
                                                <td>17%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="action col-3 col-md-12">
                            <a href="addmonthlyreport" class="create text-center">Amandemen Project Budget </a>
                        </div>
                    </div>
                    <div class="divider"></div>
                    <div class="mt-5">
                        <h4 class="title text-center">Team Project</h4>
                        <div class="box-body pb-0 pt-39">
                        <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                            <thead>
                                <tr class="top">
                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Personil Name</th>
                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Dicipline</th>
                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Plan Man-Hrd</th>
                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Actual Man-Hrd</th>
                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Start Date</th>
                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">End Date</th>
                                    <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Status</th>
                                    <th class="border-bottom-0 sorting_disabled fs-14 font-w500" rowspan="1" colspan="1" style="width: 145.391px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="odd">
                                    <td>Dito Nandian</td>
                                    <td>
                                        <a href="mainreport" class="d-flex "> <span>Project Engginering</span> </a>
                                    </td>
                                    <td>40 hrs</td>
                                    <td>40 hrs</td>
                                    <td>03-11-2023</td>
                                    <td>03-11-2024</td>
                                    <td>Active</td>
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
                        <div class="action col-3 col-md-12">
                            <a href="addmonthlyreport" class="create text-center">+ Add Team Project</a>
                        </div>
                    </div>
                    <div class="divider"></div>
                    <h4 class="title text-center">Note Report Project</h4>
                    <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                        <thead>
                            <tr class="top">
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Date</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Report Number</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Issue</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Mitigasi</th>
                                <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Status</th>
                                <th class="border-bottom-0 sorting_disabled fs-14 font-w500" rowspan="1" colspan="1" style="width: 145.391px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="odd">
                                <td>12-02-2021</td>
                                <td>
                                    <a href="mainreport" class="d-flex "> <span>Januari-V-01</span> </a>
                                </td>
                                <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry</td>
                                <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry</td>
                                <td><span class="badge badge-success">Complete</span></td>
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
                                <td>12-02-2021</td>
                                <td>
                                    <a href="mainreport" class="d-flex "> <span>Januari-V-01</span> </a>
                                </td>
                                <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry</td>
                                <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry</td>
                                <td><span class="badge badge-warning">Progress</span></td>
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
                                <td>12-02-2021</td>
                                <td>
                                    <a href="mainreport" class="d-flex "> <span>Januari-V-01</span> </a>
                                </td>
                                <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry</td>
                                <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry</td>
                                <td><span class="badge badge-danger">Draf</span></td>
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
                    <div class="action col-3 col-md-12">
                        <a href="#" data-toggle="modal" data-target="#add_client" class="create text-center">+ Create Issue</a>
                    </div>
                    <!-- form issue -->
                    <div id="add_client" class="modal custom-modal fade" role="dialog">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Mitigasi Monthly Report Project</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <form>
                                        <!-- <div class="form-group">
                                            <label>Date</label>
                                            <input type="date" class="form-control" value="">
                                        </div> -->
                                        <div class="form-group">
                                            <label>For Monhtly Report</label>
                                            <input type="text" class="form-control" value="Januari-V-01" readonly>
                                            <!-- <select class="form-control" name="monhtly report" id="">
                                                <option value="Febuari">Febuari</option>
                                                <option value="Maret">Maret</option>
                                                <option value="Juni">Juni</option>
                                            </select> -->
                                        </div>
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control" name="monhtly report" id="">
                                                <option value="Febuari">Draft</option>
                                                <option value="Maret">Progress</option>
                                                <option value="Juni">Complete</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Mitigasi</label>
                                            <textarea rows="4" class="form-control" placeholder="Enter your message here"></textarea>
                                        </div>

                                        <div class="submit-section text-center">
                                            <button class="btn btn-primary submit-btn">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END form issue -->
                    <h4 class="mb-5">Project Monthly Report</h4>
                    <div class="mt-3">
                        <div class="col-12 col-xl-12 mt-5">
                            <div class="box pd-0">
                                <div class="tab-menu-heading hremp-tabs p-0">
                                    <div class="tabs-menu1">
                                        <!-- Tabs -->
                                        <ul class="nav panel-tabs w-100 d-flex justify-content-between">
                                            <li><a href="#tab5" class="active" data-bs-toggle="tab">Januari</a></li>
                                            <li><a href="#tab6" data-bs-toggle="tab">February</a></li>
                                            <li><a href="#tab7" data-bs-toggle="tab">Maret</a></li>
                                            <li><a href="#tab8" data-bs-toggle="tab">April</a></li>
                                            <li><a href="#tab9" data-bs-toggle="tab">Mei</a></li>
                                            <li><a href="#tab10" data-bs-toggle="tab">Juni</a></li>
                                            <li><a href="#tab11" data-bs-toggle="tab">July</a></li>
                                            <li><a href="#tab12" data-bs-toggle="tab">Agustus</a></li>
                                            <li><a href="#tab9" data-bs-toggle="tab">September</a></li>
                                            <li><a href="#tab10" data-bs-toggle="tab">October</a></li>
                                            <li><a href="#tab11" data-bs-toggle="tab">November</a></li>
                                            <li><a href="#tab12" data-bs-toggle="tab">December</a></li>
                                            <!-- <li><a href="#tab5" data-bs-toggle="tab">Januari 2024</a></li>
                                            <li><a href="#tab6" data-bs-toggle="tab">February 2024</a></li>
                                            <li><a href="#tab7" data-bs-toggle="tab">Maret 2024</a></li>
                                            <li><a href="#tab8" data-bs-toggle="tab">April 2024</a></li> -->
                                        </ul>
                                    </div>
                                </div>

                                <div class="panel-body tabs-menu-body hremp-tabs1 p-0">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab5">
                                            <div class="box-body pl-15 pr-15 pb-20 table-responsive activity mt-10">
                                                <div class="action col-3">
                                                    <a href="addmonthlyreport" class="create text-center">+ Create Month Report</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="tab6">
                                            <div class="box-body pl-15 pr-15 pb-20 table-responsive mt-10">
                                                <div class="action col-5">
                                                    <a href="addmonthlyreport" class="create text-center">Update Report</a>
                                                    <a href="mainreport" class="create text-center">Result Report</a>
                                                    <a href="#" class="create text-center">Submit Report</a>
                                                    <a href="#" class="create text-center">Export Report</a>
                                                </div>    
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
                                            <div class="box-body">
                                                <div class="action col-3">
                                                    <a href="addmonthlyreport" class="create text-center">+ Create Month Report</a>
                                                </div>   
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="tab8">
                                            <div class="box-body">
                                                <div class="action col-3">
                                                    <a href="addmonthlyreport" class="create text-center">+ Create Month Report</a>
                                                </div>   
                                            </div> 
                                        </div>
                                        <div class="tab-pane" id="tab9">
                                            <div class="box-body">
                                                <div class="action col-3">
                                                    <a href="addmonthlyreport" class="create text-center">+ Create Month Report</a>
                                                </div>   
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="tab10">
                                            <div class="box-body">
                                                <div class="action col-3">
                                                    <a href="addmonthlyreport" class="create text-center">+ Create Month Report</a>
                                                </div>   
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="tab11">
                                            <div class="box-body">
                                                <div class="action col-3">
                                                    <a href="addmonthlyreport" class="create text-center">+ Create Month Report</a>
                                                </div>   
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="tab12">
                                            <div class="box-body">
                                                <div class="action col-3">
                                                    <a href="addmonthlyreport" class="create text-center">+ Create Month Report</a>
                                                </div>   
                                            </div>
                                        </div>
                                    </div>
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

    <script src="template/js/shortcode.js"></script>
@endsection