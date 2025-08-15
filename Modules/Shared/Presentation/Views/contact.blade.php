@extends('shared::layouts.admin')

@section('title', '聯絡我們 - 舞蹈工作室管理系統')
@section('page_title', '聯絡我們')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">首頁</a></li>
    <li class="breadcrumb-item active">聯絡我們</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-envelope me-2"></i>
                        聯絡表單
                    </h3>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">姓名 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">電子郵件 <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="subject">主旨 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">訊息內容 <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>
                            發送訊息
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-info-circle me-2"></i>
                        聯絡資訊
                    </h3>
                </div>
                <div class="card-body">
                    <div class="contact-info">
                        <div class="mb-3">
                            <h6><i class="bi bi-geo-alt text-primary me-2"></i>地址</h6>
                            <p class="text-muted">台北市信義區信義路五段7號</p>
                        </div>

                        <div class="mb-3">
                            <h6><i class="bi bi-telephone text-primary me-2"></i>電話</h6>
                            <p class="text-muted">(02) 2345-6789</p>
                        </div>

                        <div class="mb-3">
                            <h6><i class="bi bi-envelope text-primary me-2"></i>電子郵件</h6>
                            <p class="text-muted">info@dancestudio.com</p>
                        </div>

                        <div class="mb-3">
                            <h6><i class="bi bi-clock text-primary me-2"></i>營業時間</h6>
                            <p class="text-muted">
                                週一至週五：09:00 - 22:00<br>
                                週六至週日：10:00 - 18:00
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-map text-primary me-2"></i>
                        地圖
                    </h3>
                </div>
                <div class="card-body">
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3614.7!2d121.5654!3d25.0330!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3442abb6da9c9e1f%3A0x1206bcf082fd10a6!2sTaipei%20101!5e0!3m2!1sen!2stw!4v1234567890"
                            width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
