@extends('layouts.index')
@section('main')
<div class="main-content dashboard">
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header">
                    <div class="me-auto">
                        <h4 class="card-title mb-6">Create New Project</h4>
                        <p class="mb-0 fs-14 mt-9 ">Lorem ipsum dolor sit amet</p>
                    </div>
                </div>
                <div class="box-body pt-20">
                    <div class="themesflat-carousel-box data-effect has-bullets bullet-circle bullet24 clearfix" data-gap="30" data-column="4" data-column2="2" data-column3="1" data-auto="true">
                        <div class="box box-carousel">
                            <div class="card-top">
                                <div class="sm-f-wrap d-flex">
                                    <h5 class="icon-gold text-white bg-green">P</h5>
                                    <a href="project-details.html" class="h5 t-title">Detail Project</a>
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
                                <h6 class="font-w400 fs-16">Done: 1/3</h6>
                                <div class="progress skill-progress mb-23" style="height:7px; width: 100%;">
                                    <div class="progress-bar bg-primary progress-animated" style="width: 33%; height:7px;" role="progressbar">
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form>
                                        <div class="row">
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Project Code</label>
                                                    <input class="form-control" value="" type="text">
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Project Name</label>
                                                    <input class="form-control" value="" type="text">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Start Date</label>
                                                    <div class="cal-icon">
                                                        <input class="form-control " type="date">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>End Date</label>
                                                    <div class="cal-icon">
                                                        <input class="form-control" type="date">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Contract Value</label>
                                                    <input placeholder="Rp. 50" class="form-control" value="" type="text">
                                                </div>
                                            </div>
                                            <!-- <div class="col-sm-3 mb-0">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    <select class="select">
                                                        <option>Hourly</option>
                                                        <option selected>Fixed</option>
                                                    </select>
                                                </div>
                                            </div> -->
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Project Manager</label>
                                                    <input placeholder="" class="form-control" value="" type="text">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Client Name</label>
                                                    <div class="cal-icon">
                                                        <input class="form-control " type="text">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Location</label>
                                                    <div class="cal-icon">
                                                        <input class="form-control" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Approver</label>
                                                    <div class="cal-icon">
                                                        <input class="form-control " type="text">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <div class="custom-controls-stacked d-lg-flex align-items-center">
                                                    <label class="form-label fs-18 font-w500 color-primary">Work Status :</label>
                                                    <label class="custom-control custom-radio success me-4">
                                                        <input type="radio" class="custom-control-input" name="example-radios1" value="option1">
                                                        <span class="custom-control-label">Completed</span>
                                                    </label>
                                                    <label class="custom-control custom-radio success me-4">
                                                        <input type="radio" class="custom-control-input" name="example-radios1" value="option2">
                                                        <span class="custom-control-label">Pending</span>
                                                    </label>
                                                    <label class="custom-control custom-radio success me-4">
                                                        <input type="radio" class="custom-control-input" name="example-radios1" value="option3">
                                                        <span class="custom-control-label">On Progress</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Detail Document</label>
                                            <textarea rows="4" class="form-control" placeholder="Enter your message here"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Upload Files</label>
                                            <input class="form-control" type="file">
                                        </div>
                                        <div class="gr-btn mt-15"> <a href="#" class="btn btn-danger btn-lg mr-15 fs-16">Cancel</a> <a href="newbudgetplan" class="btn btn-primary btn-lg fs-16" onclick="not1()">Next</a> </div>
                                    </form>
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