@extends('layouts.index')
@section('main')
<div class="main-content project">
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
                    <div class="themesflat-carousel-box data-effect has-bullets bullet-circle bullet24 clearfix" style="border-radius: 5%;" data-gap="30" data-column="4" data-column2="2" data-column3="1" data-auto="true">
                        <div class="box box-carousel">
                            <div class="card-center">
                                <div class="card-body">
                                    <form>
                                        <div class="row">
                                            <div class="col-sm-3 mb-0">
                                                <div class="form-group">
                                                    <label>Project Code</label>
                                                    <input class="form-control" value="" type="text">
                                                </div>
                                            </div>
                                            <div class="col-sm-9 mb-0">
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
                                        <div class="row my-3">
                                            <div class="col-sm-6 mb-0">
                                                <div class="form-group">
                                                    <label>Contract Value</label>
                                                    <input placeholder="Rp. 50" class="form-control" value="" type="text">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Status Project :</label>
                                                    <div class="d-lg-flex align-items-center">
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
                                            <div class="row mt-5">
                                                <div class="col-sm-4 mb-0">
                                                    <div class="form-group">
                                                        <label>Korpel</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 mb-0">
                                                    <div class="form-group">
                                                        <label>Project Manager</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 mb-0">
                                                    <div class="form-group">
                                                        <label>Project Contorl</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row my-5">
                                                <h5 class="ft-22">Kode Akun Keuangan</h5>
                                                <div class="col-md-2 mb-0">
                                                    <div class="form-group">
                                                        <label>Organisasi</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mb-0">
                                                    <div class="form-group">
                                                        <label>Akun</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mb-0">
                                                    <div class="form-group">
                                                        <label>Pusat Biaya</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mb-0">
                                                    <div class="form-group">
                                                        <label>Segmen Usaha</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mb-0">
                                                    <div class="form-group">
                                                        <label>Elbi</label>
                                                        <input placeholder="" class="form-control" value="" type="text" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mb-0">
                                                    <div class="form-group">
                                                        <label>CAD</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mb-0">
                                                    <div class="form-group">
                                                        <label>Interco</label>
                                                        <input placeholder="" class="form-control" value="" type="text">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mb-0">
                                                    <div class="form-group">
                                                        <label>Kode Project SAFE</label>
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

                                            </div>
                                            <div class="form-group">
                                                <label>About Project</label>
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