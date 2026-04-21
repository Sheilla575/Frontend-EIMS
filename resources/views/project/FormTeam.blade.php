@extends('layouts.index')
@section('main')
<link rel="stylesheet" href="dist/index.css" />
<div class="main-content dashboard">
    <div class="row">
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
                                    <td class="py-2 px-0"> <span class="w-50">PRoject Namae</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">Jargas</span> </td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Code Project</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">#365900</span> </td>
                                    <td class="py-2 px-0"> <span class="w-50">Clinet</span> </td>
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
                                <tr>
                                    <td class="py-2 px-0"> <span class="w-50">Report Nomber</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">#Apr23</span> </td>
                                    <td class="py-2 px-0"> <span class="w-50">Issuance Month</span> </td>
                                    <td>:</td>
                                    <td class="py-2 px-0"> <span class="">#Apr23</span> </td>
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
                        <h4 class="card-title mb-6">Team Member Project/Cost Man Hours</h4>
                        <p class="mb-0 fs-14 mt-9 ">List Member</p>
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
                                <!-- <h6 class="font-w400 fs-16">Done: 4/5</h6> -->
                                <div class="progress skill-progress mb-23" style="height:7px; width: 100%;">
                                    <div class="progress-bar bg-primary progress-animated" style="width: 75%; height:7px;" role="progressbar">
                                    </div>
                                </div>
                                <div class="card-body">
                                <div class="table-responsive">
                                    <div id="task-profile_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                        <div class="row">
                                            <div class="col-sm-12">
                                            <style>
                                                .table-container {
                                                    display: flex;
                                                    overflow-x: auto; /* Mengizinkan scroll horizontal */
                                                    border: 1px solid #ccc;
                                                    max-width: 1900px; /* Lebar maksimum tabel (6 bulan terlihat) */
                                                }
                                                .frozen-column {
                                                    
                                                    position: sticky;
                                                    left: 0;
                                                    background-color: #ffff;
                                                    z-index: 999;
                                                    border-right: 1px solid #ddd;
                                                }
                                                .first-col {
                                                    width: 200px;
                                                    min-width: 200px;
                                                    max-width: 200px;
                                                    z-index: 999;
                                                    left: 0px;
                                                }
                                                .seconde-col {
                                                    width: 200px;
                                                    min-width: 200px;
                                                    max-width: 200px;
                                                    z-index: 999;
                                                    left: 0px;
                                                }
                                                th, td {
                                                    padding: 8px 12px;
                                                    text-align: left;
                                                    border: 1px solid #ddd;
                                                }
                                                th {
                                                    background-color: #f4f4f4; 
                                                 
                                                }
                                                .month-column {
                                                    min-width: 200px; /* Lebar per kolom bulan */
                                                }
                                            </style>
                                            <table class="table-responsive" id="task-profile" role="grid">
                                                <thead>
                                                    <tr class="top">
                                                        <th class="border-bottom-0 text-center sorting fs-14 frozen-column first-col font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style=" z-index: 999;">Item</th>
                                                        <th class="border-bottom-0 text-center sorting fs-14 frozen-column seconde-col font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style=" z-index: 999;">Dicipline</th>
                                                        <th class="border-bottom-0 text-center sorting fs-14 font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Plan Man-Hrd</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Apr-24</th> 
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">May-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jun-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jul-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Aug-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Sep-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Oct-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Nov-24</th>
                                                        <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Dec-24</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="frozen-column first-col">Dito Nandian</td>
                                                        <td class="frozen-column seconde-col">
                                                            <a href="mainreport" class="d-flex "> <span>Project Engginering</span> </a>
                                                        </td>
                                                        <td class="month-column">40 hrs</td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        <td class="month-column"><input class="form-control" value="" type="text"></td>
                                                        
                                                    </tr>
                                                </tbody>
                                            </table>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-sm-12 col-md-5">
                                                <div class="dataTables_info" id="task-profile_info" role="status" aria-live="polite">Showing 1 to 8 of 8 entries</div>
                                            </div>
                                            <div class="col-sm-12 col-md-7 ">
                                                <div class="gr-btn justify-content-left"> 
                                                    <a href="#" class="btn btn-danger btn-lg mr-15 fs-16">Cancel</a> 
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
        <div class="col-12 col-cl-12">
            <div class="box">
                <div class="box-header">
                    <div class="me-auto">
                        <h4 class="card-title mb-6">Team Member Project
                            <span class="badge badge-success">Progress</span>
                        </h4> 
                    </div>
                </div>
                <div id="gantt_here" style="position: absolute; top: 10px; left: 10px; width: 1000px; height: 500px;"></div>

            </div>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/simple-gantt-chart@latest/dist/index.min.js"></script>
<script>
    const gantt = new ganttchart.GanttChart();
    gantt.setData([
        {id: 1, text: 'Planning', startDate: new Date('2020-01-01'), days: 1},
        {id: 2, text: 'Analysis', startDate: new Date('2020-01-02'), days: 1, dependencies: [1]},
        {id: 3, text: 'Design', startDate: new Date('2020-01-04'), days: 2, dependencies: [2]},
        {id: 4, text: 'Implementation', startDate: new Date('2020-01-07'), days: 2, dependencies: [3]},
        {id: 5, text: 'Testing', startDate: new Date('2020-01-07'), days: 2, dependencies: [3]},
        {id: 6, text: 'Deployment', startDate: new Date('2020-01-10'), days: 2, dependencies: [4, 5]},
    ]);
    gantt.attachTaskClickEvent('click', task => alert(`clicked on task ${task.id}`));
    gantt.render(document.getElementById('gantt_here'));
</script>
@endsection