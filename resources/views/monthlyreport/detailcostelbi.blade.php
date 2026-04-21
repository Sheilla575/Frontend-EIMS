@extends('layouts.index')
@section('main')
<div class="main-content dashboard">
    <div class="row">
        <div class="col-10 col-xl-12">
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
                        <p class="mb-0 fs-14 mt-9 ">Maret - Report</p>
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
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <div id="task-profile_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">

                                            <style>
                                                .table-container {
                                                    display: flex;
                                                    overflow-x: auto;
                                                    /* Mengizinkan scroll horizontal */
                                                    border: 1px solid #ccc;
                                                    max-width: 1900px;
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
                                                    border-collapse: collapse;
                                                    width: 100%;
                                                }

                                                th,
                                                td {
                                                    padding: 8px 12px;
                                                    text-align: left;
                                                    border: 1px solid #ddd;
                                                }

                                                th {
                                                    background-color: #f4f4f4;
                                                    position: sticky;
                                                }

                                                .month-column {
                                                    min-width: 200px;
                                                    /* Lebar per kolom bulan */
                                                }
                                            </style>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="table-container">
                                                        <!-- Progress, Earning, Cost, Income -->
                                                        <table class="table-responsive" id="task-profile" role="grid">
                                                            <thead>
                                                                <tr class="top">
                                                                    <th class="border-bottom-0 text-center sorting fs-14 frozen-column font-w500" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 26.6562px;">Item</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Apr-25</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Apr-25 Verified</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">jun-25</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">jun-25 Verified</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jul-25</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Jul-25 Verified</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Aug-25</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Aug-25 Verified</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Sep-25</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Sep-25 Verified</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Okt-25</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Okt-25 Verified</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Nov-25</th>
                                                                    <th class="border-bottom-0 sorting fs-14 font-w500 text-center month-column" tabindex="0" aria-controls="task-profile" rowspan="1" colspan="1" style="width: 222.312px;">Nov-25 Verified</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td class="frozen-column">101 Upah Dasar </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">102 Upah </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">103 Lembur </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">104 PPh Pasal 21 Beban Perusahaan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">105 Jamsostek </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">106 Bonus </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">107 Tunjangan Jabatan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">108 Tunjangan Umum </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">109 Tunjangan Cuti </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">110 Tunjangan keagamaan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">111 Tunjangan Kehadiran </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">112 Iuran DPLK </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">113 Tunjangan Insentif Prestasi </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">114 Perawatan Kesehatan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">115 Tunjangan Kesetiaan Kerja </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">116 Tunjangan Akhir Masa Bakti </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">117 Ganti Rugi (Vergoeding) RD/Jabatan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">118 Gaji Direksi & Komisaris </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">119 Honorarium Komite Audit </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">120 Pesangon </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">121 Santunan Purna Jabatan Direksi </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">122 Tunjangan Purna Jabatan Komisaris </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">123 Tunjangan Kesukaran </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">124 BPJS Kesehatan Beban Perusahaan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">125 BPJS Ketenagakerjaan - Jaminan Pensiun </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">221 Bahan Kimia </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">222 Bahan Bakar (BBM) </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>

                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">223 Inventaris dan Peralatan Kantor </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">224 Perlengkapan Kantor (ATK) </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">225 Cetakan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">226 Peralatan/Perlengkapan K3 </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">227 Alat-alat (Tools) </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">228 Suku Cadang </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">229 Material Umum </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">230 Pemakaian Gas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">301 Pemakaian Listrik </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">302 Pemakaian Air </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">303 Survei dan Studi </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">304 Pos dan Telekomunikasi </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">305 Pengangkutan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">306 Transport Lokal (Tol & Parkir) </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">307 Komunikasi Publik </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">308 Sewa </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">309 ----------------------------- </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">310 Bank </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">311 Pemeliharaan Bangunan Kantor & Penunjang Operasi </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">312 Pemeliharaan Bangunan Wisma </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">313 Pemeliharaan Jaringan Pipa Gas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">314 Pemeliharaan Mesin & Peralatan Gas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">315 Pemeliharaan Kendaraan Bermotor </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">316 Pemeliharaan Peralatan Kantor </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">317 Pemeliharaan Inventaris Lain-lain </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">318 Premi Pensiun </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">319 Asuransi Asset </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">320 Pengelolaan Lingkungan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">321 Makan dan/atau Minum Pekerja </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">322 Jasa Konsultan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">323 Jasa Lainnya </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">401 Penyusutan Bangunan Kantor dan Penunjang Operasi </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">402 Penyusutan Bangunan Wisma </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">403 Penyusutan Jaringan Pipa Gas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">404 Penyusutan Mesin & Peralatan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">405 Penyusutan Kendaraan Bermotor </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">406 Penyusutan Peralatan Kantor </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">407 Penyusutan Inventaris Lain-lain </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">408 Penyisihan Persediaan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">409 Penyisihan Piutang </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">410 Penyusutan Aset Sewa </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">411 Penyusutan Aset Kerjasama Operasi </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">412 Amortisasi Aset Tak Berwujud </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">413 Amortisasi Pemanfaatan Dana Pensiun </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">414 Amortisasi Beban Tangguhan Hak Atas Tanah </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">415 Amortisasi Beban Sewa Jangka Panjang </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">416 Penyusutan Aset Belum Terpasang </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">501 Perjalanan Dinas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">502 Jamuan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">503 Penerimaan/Pemindahan Pekerja </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">504 Pembinaan/Pendidikan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">505 Perayaan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">506 Iuran BPH Migas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">507 Perijinan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">508 -------------------------- </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">509 Penugasan Sementara (Detasering) </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">510 Pakaian Dinas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">511 PBB </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">512 Keanggotaan </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">513 Pajak dan Retribusi Daerah </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">514 Majalah/Surat Kabar </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">515 Relasi dengan Pelanggan Gas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">516 Relasi dengan Pemasok Gas </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="frozen-column">517 Tanggung Jawab Sosial dan Lingkungan (CSR) </td>
                                                                    <td>1.000.000</td>
                                                                    <td>1.000.000</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
                                                                    <td>0.00</td>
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
                    </div>
                    <!-- /.themesflat-carousel -->
                </div>
            </div>
        </div>
    </div>

</div>
@endsection