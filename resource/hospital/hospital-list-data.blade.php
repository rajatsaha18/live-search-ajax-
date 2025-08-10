<div class="row">
    @foreach($hospitalList as $hospital)
        <div class="col-md-8 mx-auto mt-5">
            <div class="card shadow-lg border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <a href="{{route('hospital.list.details',str_replace(' ', '-', strtolower($hospital->slug)))}}" class="card-title font-weight-bold mb-3">{{$hospital->slug}}</a>
                        <i class="fa fa-envelope text-muted"></i>
                    </div>
                    <p class="mb-2"><span class="text-primary"><i class="fas fa-map-marker-alt"></i> Address : </span> {{$hospital->address ?? 'N/A'}}</p>
                    <p class="mb-2"><span class="text-primary"><i class="fas fa-phone"></i> Mobile : </span> {{$hospital->mobile ?? 'N/A'}}</p>
                    <p class="mb-2"><span class="text-primary"><i class="fas fa-male"></i> Founder : </span> {{$hospital->founder ?? 'N/A'}}</p>
                    <p class="mb-3"><span class="text-primary"><i class="fas fa-envelope"></i> Email : </span> {{$hospital->email ?? 'N/A'}}</p>

                    <a href="{{route('hospital.list.details',str_replace(' ', '-', strtolower($hospital->slug)))}}" class="btn btn-primary">View More</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="paginate_margin">
    {{$hospitalList->links()}}
</div>
