@extends('frontend.layouts.app')
@section('content')
<style>
.paginate_margin {
    margin-top: 20px;
}
</style>
 <!-- page-title -->
 
 <div class="ttm-page-title-row">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center"  style="min-height:40px!important;padding-top:30px!important">
                    <div class="page-title-heading">
                        <h1 class="title">Hospital List</h1>
                    </div>
                    <div class="breadcrumb-wrapper">
                        <span class="mr-1"><i class="ti ti-home"></i></span>
                        <a title="Homepage" href="#">Home</a>
                        <span class="ttm-bread-sep">&nbsp;/&nbsp;</span>
                        <span class="ttm-textcolor-skincolor">Hospital List</span>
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
        <div class="container mt-2">
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif


        <!--Search hospital list-->
        <div class="row mb-4 justify-content-center">
        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-primary text-white">
                        <i class="fas fa-search"></i>
                    </span>
                </div>
                <input type="text" id="search" class="form-control" placeholder="Search hospital name...">
            </div>
        </div>
    </div>
        <!--hospital list container-->
        <div id="hospital-data">
            @include('frontend.pages.hospital.hospital-list-data');
        </div>
        </div>

    </section>


</div>
<!--team-section end-->


</div><!--site-main end-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    function fetch_data(page, search=''){
        $.ajax({
            url: "{{route('hospital.list')}}?page=" + page + "&search=" + search,
            success: function(data) {
                $('#hospital-data').html(data);
            }
        });
    }

    // search event
    $('#search').on('keyup',function(){
        let search = $(this).val();
        fetch_data(1,search);
    });

    // pagination click event(dynamic)
    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        let search = $('#search').val();
        fetch_data(page, search);
    });
}); 
</script>
@endsection
