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
                    <div class="col-12 col-xl-12 mt-5">
                        <div class="box pd-0">
                            <div class="tab-menu-heading hremp-tabs p-0">
                                <div class="tabs-menu1">
                                    <!-- Tabs -->
                                    <ul class="nav panel-tabs w-100 d-flex justify-content-right" style="background-color: transparent;">
                                        <li><a href="#Document" class="active" data-bs-toggle="tab">Document</a></li>
                                        <li><a href="#PMP"  data-bs-toggle="tab">Budget Plan Project</a></li>
                                        <li><a href="#Team" data-bs-toggle="tab">Team Project</a></li>
                                        <li><a href="#ManHrs" data-bs-toggle="tab">Cost Manhours</a></li>
                                        <li><a href="#Monthly" data-bs-toggle="tab">Monthly Report</a></li>
                                        <li><a href="#Risk" data-bs-toggle="tab">Risk Register</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="panel-body tabs-menu-body hremp-tabs1 p-0">
                                <div class="tab-content">
                                    <!-- Tabs Budget Plan Project -->
                                    <div class="tab-pane" id="PMP">
                                        <div class="box-body pl-15 pr-15 pb-20 table-responsive activity mt-10">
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
                                            <div class="divinder"></div>
                                            
                                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer" id="task-profile" role="grid">
                                                <thead>
                                                    <tr class="top">
                                                        <th class="border-bottom-0 text-center sorting fs-18 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 26.6562px;"></th>
                                                        <th class="border-bottom-0 sorting fs-18 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 28.312px;">Elbi</th>
                                                        <th class="border-bottom-0 sorting fs-18 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 28.312px;">Urairan</th>
                                                        <th class="border-bottom-0 sorting fs-18 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 28.312px;">Jumlah</th>
                                                        <th class="border-bottom-0 sorting fs-18 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 28.312px;">CV%</th>
                                                        <th class="border-bottom-0 sorting fs-18 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 28.312px;">Keterangan</th>
                                                        
                                                      </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="odd">
                                                        <td class="text-center">1</td>
                                                        <td></td>
                                                        <td>
                                                            <h6 href="#" class="d-flex "> <span>Beban Proyek (A)</span> </h6>
                                                        </td>
                                                        <td>Rp 1.368.696.718</td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td></td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Beban Personil</span> </a>
                                                        </td>
                                                        <td>Rp 1.015.519.718,03</td>
                                                        <td></td>
                                                        <td class="text-danger">Kebutuhan Man-Hours UnitRate</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td>102</td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <li class="ml-10">Personil Project Hired</li> </a>
                                                        </td>
                                                        <td>Rp 75.000.000,00</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td>102</td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <li class="ml-10">Personil PB 84*</li> </a>
                                                        </td>
                                                        <td>50.000.000,00</td>
                                                        <td>2.50 %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td>102</td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <li class="ml-10">Personel Head Office (HO) Matirx</li> </a>
                                                        </td>
                                                        <td>Rp 890.519.718,03</td>
                                                        <td>44.53 %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td>322</td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Beban Pihak Ketiga</span> </a>
                                                        </td>
                                                        <td>Rp 222.000.000,00</td>
                                                        <td> </td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td></td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Biaya Tidak Langsung</span> </a>
                                                        </td>
                                                        <td>Rp 81.750.000,00</td>
                                                        <td> %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td></td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <span>Contigency*</span> </a>
                                                        </td>
                                                        <td>Rp 49.427.000,00</td>
                                                        <td>2.47 %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center">2</td>
                                                        <td></td>
                                                        <td>
                                                            <h6 href="#" class="d-flex "> <span>Management Reserve (B)</span> </h6>
                                                        </td>
                                                        <td>-</td>
                                                        <td>0.00 %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center">3</td>
                                                        <td></td>
                                                        <td>
                                                            <h6 href="#" class="d-flex "> <span>Biaya Operational (C)</span> </h6>
                                                        </td>
                                                        <td>Rp 110.000.000,00</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td>102</td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <span class="ml-10">Personil Operation (Opex)*</span> </a>
                                                        </td>
                                                        <td>Rp 50.000.000,00</td>
                                                        <td>2.50 %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td>323</td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <span class="ml-10">Jasas Tools/Software & invest. Return</span> </a>
                                                        </td>
                                                        <td>Rp 60.000.000,00</td>
                                                        <td>3.00 %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center">4</td>
                                                        <td></td>
                                                        <td>
                                                            <h6 href="#" class="d-flex "> <span>PPH Final (D)</span> </h6>
                                                        </td>
                                                        <td>Rp 70.000.000,00</td>
                                                        <td>3.50 %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center">5</td>
                                                        <td></td>
                                                        <td>
                                                            <h6 href="#" class="d-flex "> <span>Total Biaya (A + B + C +D)</span> </h6>
                                                        </td>
                                                        <td>Rp 1.548.696.718,03</td>
                                                        <td>77.43 %</td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center">6</td>
                                                        <td></td>
                                                        <td>
                                                            <h6 href="#" class="d-flex "> <span>Nilai Kontrak Tanpa PPN 11% (E)</span> </h6>
                                                        </td>
                                                        <td>2.000.000.000,00</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center"></td>
                                                        <td></td>
                                                        <td>
                                                            <a href="#" class="d-flex "> <span class="ml-10">Nilai Kontrak Termasuk PPN 11%* (E)</span> </a>
                                                        </td>
                                                        <td>2.220.000.000,00</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr class="odd">
                                                        <td class="text-center">7</td>
                                                        <td></td>
                                                        <td>
                                                            <h6 href="#" class="d-flex "> <span>Potensi Keuntungan (E-(A+B+C+D))</span> </h6>
                                                        </td>
                                                        <td>Rp 451.303.281,97</td>
                                                        <td>22.57 %</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- End Tabs Budget Plan Project -->
                                    <!-- Tabs Teams Project -->
                                    <div class="tab-pane active" id="Team">
                                        <div class="box-body pl-15 pr-15 pb-20 table-responsive activity mt-10">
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
                                                        <td>308 hrs</td>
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
                                                <a href="formteamproject" class="create text-center">+ Add Team Project</a>
                                            </div>
                                            <div class="divider"></div>
                                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                                <thead>
                                                    <tr class="top">
                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="2" colspan="1" style="width: 110.719px;">Personal Head Office (HO) / Matrix</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><h6>Total Project Manhours</h6></td>
                                                        <td class="text-left"><h6>7.832</h5></td>
                                                    </tr>
                                                    <tr>
                                                        <td><h6>Unit Rate Manhours</h6></td>
                                                        <td class="text-left"><h6><span class="text-right mr-5">Rp </span> 120.086,79</h6></td>
                                                    </tr>
                                                    <tr>
                                                        <td><h6>Beban Personil</h6></td>
                                                        <td class="text-left"><h6><span class="text-right mr-5">Rp </span> 940.519.718,03</h6></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                                <thead>
                                                    <tr class="top">
                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="2" colspan="1" style="width: 110.719px;">Personal Project Hire</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><h6>Total Project Manhours</h6></td>
                                                        <td class="text-left"><h5>7.832</h5></td>
                                                    </tr>
                                                    <tr>
                                                        <td><h6>Unit Rate Manhours</h6></td>
                                                        <td class="text-left"><h6><span class="text-right mr-5">Rp </span> 120.086,79</h6></td>
                                                    </tr>
                                                    <tr>
                                                        <td><h6>Beban Personil</h6></td>
                                                        <td class="text-left"><h6><span class="text-right mr-5">Rp </span> 940.519.718,03</h6></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="action col-3 col-md-12">
                                                <a href="" class="create text-center">Cost Manhours</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Tabs Teams Project -->
                                    <!-- Tabs Cost Man Hours -->
                                     <style>
                                        .sticky-col {
                                        position: -webkit-sticky;
                                        position: sticky;
                                        background-color: white;
                                        }
                                        .first-col {
                                        width: 100px;
                                        min-width: 100px;
                                        max-width: 100px;
                                        left: 0px;
                                        }
                                     </style>
                                    <div class="tab-pane" id="ManHrs">
                                        <div class="box-body pl-15 pr-15 pb-20 table-responsive activity mt-10">
                                            <div class="box-body pb-0 pt-19">
                                                <div class="action col-5 col-md-12">
                                                    <a href="formteamproject" class="create text-center">+ Detail Man Hrs</a>
                                                </div>
                                                <h4 class="title">Personal Head Office (HO) / Matrix</h4>
                                                <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                                    <thead>
                                                        <tr class="top">
                                                            <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Personil Name</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Dicipline</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Total Plan Man-Hrd</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jan-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Feb-24</th> 
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Mar-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Apr-24</th> 
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">May-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jun-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jul-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Aug-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Sep-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Oct-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Nov-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Dec-24</th>
                                                            <th class="border-bottom-0 sorting_disabled fs-14 font-w500" rowspan="1" colspan="1" style="width: 145.391px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="odd">
                                                            <td>Dito Nandian</td>
                                                            <td>
                                                                <a href="mainreport" class="d-flex "> <span>Project Engginering</span> </a>
                                                            </td>
                                                            <td class="text-center">396  <span class="text-right">hrs</span></td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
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
                                                            <td colspan="2">Total Plan Manhours</td>
                                                            <td class="text-center" colspan="1">7.089 <span class="text-right">hrs</span></td>
                                                            <td class="text-right" colspan="15"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="box-body pb-0 pt-20">
                                                <h4 class="title">Personal Project Hire</h4>
                                                <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                                    <thead>
                                                        <tr class="top">
                                                            <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Personil Name</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Dicipline</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Total Plan Man-Hrd</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jan-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Feb-24</th> 
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Mar-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Apr-24</th> 
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">May-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jun-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jul-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Aug-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Sep-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Oct-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Nov-24</th>
                                                            <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Dec-24</th>
                                                            <th class="border-bottom-0 sorting_disabled fs-14 font-w500" rowspan="1" colspan="1" style="width: 145.391px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="odd">
                                                            <td>Dito Nandian</td>
                                                            <td>
                                                                <a href="mainreport" class="d-flex "> <span>Project Engginering</span> </a>
                                                            </td>
                                                            <td class="text-center">396  <span class="text-right">hrs</span></td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
                                                            <td class="text-center">33</td>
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
                                                            <td colspan="2">Total Plan Manhours</td>
                                                            <td class="text-center" colspan="1">7.089 <span class="text-right">hrs</span></td>
                                                            <td class="text-right" colspan="15"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- <div class="divider"></div> -->
                                            <!-- <table class="table table-vcenter text-nowrap table-bordered dataTable no-footer mw-100" id="task-profile" role="grid">
                                                <thead>
                                                    <tr class="top">
                                                        <th class="border-bottom-0 sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Personil Name</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 sticky-col" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Dicipline</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 sticky-col" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 110.719px;">Total Plan Man-Hrd</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jan-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Feb-24</th> 
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Mar-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Apr-24</th> 
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">May-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jun-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jul-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Aug-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Sep-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Oct-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Nov-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Dec-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jan-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Feb-25</th> 
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Mar-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Apr-25</th> 
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">May-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jun-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jul-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Aug-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Sep-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Oct-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Nov-25</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Dec-25</th>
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
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
                                                        <td class="text-center">33</td>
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
                                            </table> -->
                                        </div>
                                    </div>
                                    <!-- End Tabs Cost Man Hours -->
                                    <!-- Tabs Attachment File -->
                                    <div class="tab-pane" id="Document">
                                        <div class="box-body pl-15 pr-15 pb-20 table-responsive activity mt-10">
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
                                    </div>
                                    <!-- End Tabs Attachment File -->
                                    <!-- Tabs Risk Register -->
                                    <div class="tab-pane" id="Risk">
                                        <div class="box-body pl-15 pr-15 pb-20 table-responsive activity mt-10">
                                            <h4 class="title text-center">Risk Register</h4>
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
                                        </div>
                                        <!-- form issue -->
                                        <div id="add_client" class="modal custom-modal fade" role="dialog">
                                            <div class="modal-dialog modal-dialog-centered modal-lg" style="width: 2000px;">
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
                                    </div>
                                    <!-- End Risk Register -->
                                    <!-- Tabs Monthly Report -->
                                    <div class="tab-pane" id="Monthly">
                                        <div class="box-body pl-15 pr-15 pb-20 table-responsive activity mt-10">
                                            <h4 class="title text-center">Project Monthly Report</h4>
                                            <div class="mt-3">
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
                                                                            <tr class="odd">
                                                                                <td>
                                                                                <ul>
                                                                                        <li><input type="checkbox" value=""> Plan Cost Manhours</li>
                                                                                        <li><input type="checkbox" value=""> Cum Plan Cost Manhours</li>
                                                                                        <li><input type="checkbox" value=""> Actual Cost Manhours</li>
                                                                                        <li><input type="checkbox" value=""> Cum Cost Manhours</li>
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
                                    <!-- Ends Tabs Monthly Report -->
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