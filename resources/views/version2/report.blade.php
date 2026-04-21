@extends('layouts.index')
@section('main')
<div class="main-content">
    <div class="col">
        <h3>Report Bulan September</h3>
        <div class="row">
            <div class="col-12 col-md-12 col-xl-12">
                <div class="row">
                    <div class="col-md-2 col-sm-3">
                        <div class="form-group"> <label class="form-label">Mont:</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text"><i class='bx bx-calendar'></i> </div>
                                </div><input class="form-control fc-datepicker" placeholder="DD-MM-YYYY" type="text">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-3">
                        <div class="form-group"> <label class="form-label">Select Status:</label> <select name="attendance" class="form-control custom-select select2 select2-hidden-accessible" data-placeholder="Select Priority" tabindex="-1" aria-hidden="true"
                                data-select2-id="select2-data-16-akyu">
                                <option label="Select Priority" data-select2-id="select2-data-18-ezae"></option>
                                <option value="1">Proposal</option>
                                <option value="2">Ongoing</option>
                                <option value="3">Complete</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-3">
                        <div class="form-group"> <label class="form-label">Project Manager:</label> <select name="attendance" class="form-control custom-select select2 select2-hidden-accessible" data-placeholder="Select Priority" tabindex="-1" aria-hidden="true"
                                data-select2-id="select2-data-16-akyu">
                                <option label="Select Priority" data-select2-id="select2-data-18-ezae"></option>
                                <option value="1">User 1</option>
                                <option value="2">User 2</option>
                                <option value="3">User 3</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-3">
                        <div class="form-group"> <label class="form-label">Korperl:</label> <select name="attendance" class="form-control custom-select select2 select2-hidden-accessible" data-placeholder="Select Priority" tabindex="-1" aria-hidden="true"
                                data-select2-id="select2-data-16-akyu">
                                <option label="Select Priority" data-select2-id="select2-data-18-ezae"></option>
                                <option value="1">User 1</option>
                                <option value="2">User 2</option>
                                <option value="3">User 3</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2">
                        <div class="form-group mt-32"> <a href="#" class="btn bg-primary btn-block color-white">Search</a> </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="card-center">
        <div class="card-body">
            <div class="table-responsive">
                <div id="task-profile_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                    <style>
                        .table-container {
                            display: flex;
                            overflow-x: auto;
                            /* Mengizinkan scroll horizontal */
                            /* border: 1px solid #ccc; */
                            max-width: auto;
                            /* Lebar maksimum tabel (6 bulan terlihat) */
                        }

                        .frozen-column {
                            min-width: 480px;
                            /* Lebar kolom pertama */
                            position: sticky;
                            left: 0;
                            background-color: #ffff;
                            z-index: 2;
                            border-right: 1px solid #ddd;
                        }

                        table {
                            /* border-collapse: collapse; */
                            width: 100%;
                        }

                        th,
                        td {
                            padding: 8px 12px;
                            text-align: left;
                            border: 0.5px solid #ddd;
                        }

                        th {
                            background-color: #f4f4f4;
                            position: sticky;
                        }

                        .default-column {
                            min-width: 150px;
                            /* Lebar per kolom bulan */
                        }

                        .text-colom {
                            min-width: 450px;
                            /* Lebar per kolom bulan */
                        }
                    </style>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-container">
                                <!-- Progress, Earning, Cost, Income -->
                                <table class="table-responsive" id="task-profile" role="grid">
                                    <thead>
                                        <tr>
                                            <td class="border-bottom-0 sorting fs-14 font-w500 frozen-column font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="" colspan="1"></td>
                                            <td class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="" colspan="5">General Information</td>
                                            <td class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="" colspan="3">Progress</td>
                                            <td class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="" colspan="1">Issue</td>
                                            <td class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="" colspan="1">Risk</td>
                                            <td class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="" colspan="5">PIC</td>
                                        </tr>
                                        <tr class="top">
                                            <th class="text-center sorting fs-14 frozen-column font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 26.6562px;">Project</th>
                                            <!-- Information Project -->
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Client</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Nilai Kontrak (Exl ppn)</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Start Date</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Finis Date</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Remaining Days</th>
                                            <!-- Data Progress -->
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Plan</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Actual</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Dev</th>
                                            <!-- Risk Register -->
                                            <th class="sorting fs-14 font-w500 text-center text-colom" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 1000px;">Issue</th>
                                            <!-- Issue Register -->
                                            <th class="sorting fs-14 font-w500 text-center text-colom" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 1000px;">Action / Mitigation</th>
                                            <!-- Progress -->
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">% Cum Payment (excl. PPN)</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Korpel</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">PM</th>
                                            <th class="sorting fs-14 font-w500 text-center default-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">PC</th>

                                            <th class="sorting fs-14 font-w500 text-center text-colom" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1">Remarks</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="frozen-column">Jasa Project Management Consultant (PMC) untuk Pekerjaan PMO - Biomenthane Injection Point SPK 1</td>
                                            <td>MEDCO</td>
                                            <td> 14,369,212,500 </td>
                                            <td>01-Aug-2020</td>
                                            <td>31-Jul-2025</td>
                                            <td>0</td>
                                            <!-- Progress -->
                                            <td class="text-center">2%</td>
                                            <td class="text-center">4%</td>
                                            <td class="text-center">5%</td>
                                            <!-- Issue -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- Action -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- PIC -->
                                            <td>99.76%</td>
                                            <td>Manwar</td>
                                            <td>Ghani</td>
                                            <td>Ghani</td>
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>

                                        </tr>
                                        <tr>
                                            <td class="frozen-column">PHR - Jasa Pendukung Manajemen Proyek Lapangan</td>
                                            <td>PHE ONWJ</td>
                                            <td> 14,369,212,500 </td>
                                            <td>01-Aug-2020</td>
                                            <td>31-Jul-2025</td>
                                            <td>0</td>
                                            <!-- Progress -->
                                            <td class="text-center">2%</td>
                                            <td class="text-center">4%</td>
                                            <td class="text-center">5%</td>
                                            <!-- Issue -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- Action -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- PIC -->
                                            <td>99.76%</td>
                                            <td>Manwar</td>
                                            <td>Ghani</td>
                                            <td>Ghani</td>
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                        </tr>
                                        <tr>
                                            <td class="frozen-column">Pembuatan dan Update Asbult P&ID Plaju & SG RU III Plaju</td>
                                            <td>MEDCO</td>
                                            <td> 14,369,212,500 </td>
                                            <td>01-Aug-2020</td>
                                            <td>31-Jul-2025</td>
                                            <td>0</td>
                                            <!-- Progress -->
                                            <td class="text-center">2%</td>
                                            <td class="text-center">4%</td>
                                            <td class="text-center">5%</td>
                                            <!-- Issue -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- Action -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- PIC -->
                                            <td>99.76%</td>
                                            <td>Manwar</td>
                                            <td>Ghani</td>
                                            <td>Ghani</td>
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                        </tr>
                                        <tr>
                                            <td class="frozen-column">Chemical Line Assessment Unit PP & UTL RU-III Plaju</td>
                                            <td>MEDCO</td>
                                            <td> 14,369,212,500 </td>
                                            <td>01-Aug-2020</td>
                                            <td>31-Jul-2025</td>
                                            <td>0</td>
                                            <!-- Progress -->
                                            <td class="text-center">2%</td>
                                            <td class="text-center">4%</td>
                                            <td class="text-center">5%</td>
                                            <!-- Issue -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- Action -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- PIC -->
                                            <td>99.76%</td>
                                            <td>Manwar</td>
                                            <td>Ghani</td>
                                            <td>Ghani</td>
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                        </tr>
                                        <tr>
                                            <td class="frozen-column">PMC Proyek Pembangunan Jaringan GasKita tahun 2023-2025</td>
                                            <td>MEDCO</td>
                                            <td> 14,369,212,500 </td>
                                            <td>01-Aug-2020</td>
                                            <td>31-Jul-2025</td>
                                            <td>0</td>
                                            <!-- Progress -->
                                            <td class="text-center">2%</td>
                                            <td class="text-center">4%</td>
                                            <td class="text-center">5%</td>
                                            <!-- Issue -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- Action -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- PIC -->
                                            <td>99.76%</td>
                                            <td>Manwar</td>
                                            <td>Ghani</td>
                                            <td>Ghani</td>
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                        </tr>
                                        <tr>
                                            <td class="frozen-column">Study Proyek Hilirisasi Petrokimia, Study Proyek Pengembangan Biofuel & Pengelolaan Key Performance Indicator</td>
                                            <td>MEDCO</td>
                                            <td> 14,369,212,500 </td>
                                            <td>01-Aug-2020</td>
                                            <td>31-Jul-2025</td>
                                            <td>0</td>
                                            <!-- Progress -->
                                            <td class="text-center">2%</td>
                                            <td class="text-center">4%</td>
                                            <td class="text-center">5%</td>
                                            <!-- Issue -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- Action -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- PIC -->
                                            <td>99.76%</td>
                                            <td>Manwar</td>
                                            <td>Ghani</td>
                                            <td>Ghani</td>
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                        </tr>
                                        <tr>
                                            <td class="frozen-column">Jasa Technical Assistance Services (TAS) JARGAS</td>
                                            <td>MEDCO</td>
                                            <td> 14,369,212,500 </td>
                                            <td>01-Aug-2020</td>
                                            <td>31-Jul-2025</td>
                                            <td>0</td>
                                            <!-- Progress -->
                                            <td class="text-center">2%</td>
                                            <td class="text-center">4%</td>
                                            <td class="text-center">5%</td>
                                            <!-- Issue -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- Action -->
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                            <!-- PIC -->
                                            <td>99.76%</td>
                                            <td>Manwar</td>
                                            <td>Ghani</td>
                                            <td>Ghani</td>
                                            <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12 col-md-7 text-right">
                            <div class="gr-btn mt-15">
                                <a href="inputFprojectvalue" class="btn btn-danger btn-lg mr-15 fs-16">Back</a>
                                <a href="information-project" class="btn btn-primary btn-lg fs-16" onclick="not1()">Next</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- APP JS -->
<script src="{{ asset('template/js/main.js') }}"></script>
<script src="{{ asset('template/js/dashboard.js') }}"></script>
<script src="{{ asset('template/js/shortcode.js') }}"></script>
<script src="{{ asset('template/js/pages/dashboard.js') }}"></script>
@endsection