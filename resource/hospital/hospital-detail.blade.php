@extends('frontend.layouts.app')
@section('content')

 <!-- page-title -->
 
 <div class="ttm-page-title-row">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center"  style="min-height:40px!important;padding-top:30px!important">
                    <div class="page-title-heading">
                        <h1 class="title">Hospital Detail</h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <span class="mr-1"><i class="ti ti-home"></i></span>
                        <a title="Homepage" href="#">Home</a>
                        <span class="ttm-bread-sep">&nbsp;/&nbsp;</span>
                        <span class="ttm-textcolor-skincolor">Hospital Detail</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3 head-cat">
        <h3 class="text-center  pt-2 pb-2" style="color:white;background-color:#0328AF">Hospital List</h3>
    <div>
</div><!-- page-title end-->


<!--site-main start-->
<div class="site-main">

<!--shop-views-section-->
<div class="site-main">

    <section class="sidebar ttm-sidebar-right clearfix">
        <div class="container mt-5">
            <div class="row">
                <!-- Left Side -->
                <div class="col-md-6">
                <h5 class="font-weight-bold">{{$hospital->name}}</h5>
                <p><i class="fa fa-map-marker"></i> {{$hospital->address}}</p>
                <p><i class="fa fa-mobile"></i> {{$hospital->mobile}}</p>
                <p><i class="fa fa-envelope"></i> {{$hospital->email}}</p>
                </div>

                <!-- Right Side -->
                <div class="col-md-6">
                <h6 class="font-weight-bold">Founders</h6>
                <p>{{$hospital->founders}}</p>

                <h6 class="font-weight-bold">Legal Name</h6>
                <p>{{$hospital->name}}</p>
                </div>
            </div>
        </div>

    </section>


</div>
<!--team-section end-->


</div><!--site-main end-->
@endsection
