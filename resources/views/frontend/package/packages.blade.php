@extends('frontend.layouts.app')
@section('content')
<style>
    .bb-plan-card {
        border: 1px solid rgba(233, 30, 99, .14);
        border-radius: 8px;
        background: #fff;
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }
    .bb-plan-card:hover {
        transform: translateY(-6px);
        border-color: rgba(233, 30, 99, .38);
        box-shadow: 0 18px 38px rgba(25, 20, 35, .12);
    }
    .bb-plan-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        background: rgba(233, 30, 99, .1);
        color: #c2185b;
        font-weight: 600;
        padding: 6px 12px;
    }
</style>
<section class="pt-6 pb-4 bg-white text-center">
    <div class="container">
        <h1 class="mb-0 fw-600 text-dark">{{ translate('Select Your Package') }}</h1>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="aiz-carousel" data-items="4" data-xl-items="3" data-md-items="2" data-sm-items="1" data-dots='true' data-infinite='true' data-autoplay='true'>
            @foreach ($packages as $key => $package)
                <div class="carousel-box">
                    <div class="bb-plan-card overflow-hidden shadow-none">
                        <div class="card-body">
                            <div class="text-center mb-4 mt-3">
                                @if($package->image)
                                    <img class="mw-100 mx-auto mb-4" src="{{ uploaded_asset($package->image) }}" height="130">
                                @else
                                    <div class="size-90px rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center" style="background: rgba(233, 30, 99, .1); color: #c2185b;">
                                        <i class="las la-gem la-3x"></i>
                                    </div>
                                @endif
                                @if($package->id != 1)
                                    <div class="bb-plan-badge mb-3"><i class="las la-crown mr-1"></i>{{ translate('Premium') }}</div>
                                @endif
                                <h5 class="mb-3 h5 fw-600">{{$package->name}}</h5>
                            </div>
                            <ul class="list-group list-group-raw fs-15 mb-5">
                                <li class="list-group-item py-2">
                                    <i class="las la-check text-success mr-2"></i>
                                    {{ $package->express_interest }} {{ translate('Express Interests') }}
                                </li>
                                <li class="list-group-item py-2">
                                    <i class="las la-check text-success mr-2"></i>
                                    {{ $package->photo_gallery }} {{ translate('Galley Photo Upload') }}
                                </li>
                                <li class="list-group-item py-2">
                                    <i class="las la-check text-success mr-2"></i>
                                    {{ $package->contact }} {{ translate('Contact Info View') }}
                                </li>
                                <li class="list-group-item py-2 text-line-through">
                                    @if( $package->auto_profile_match == 0 )
                                        <i class="las la-times text-danger mr-2"></i>
                                        <del class="opacity-60">{{ translate('Show Auto Profile Match') }}</del>
                                    @else
                                        <i class="las la-check text-success mr-2"></i>
                                        {{ translate('Show Auto Profile Match') }}
                                    @endif
                                </li>
                            </ul>
                            <div class="mb-5 text-dark text-center">
                                @if ($package->id == 1)
                                    <span class="display-4 fw-600 lh-1 mb-0">{{ translate('Free') }}</span>
                                @else
                                    <span class="display-4 fw-600 lh-1 mb-0">{{single_price($package->price)}}</span>
                                @endif
                                <span class="text-secondary d-block">{{$package->validity}} {{translate('Days')}}</span>
                            </div>
                            <div class="text-center">
                                @if ($package->id != 1)
                                    @if(Auth::check())
                                        <a href="{{ route('package_payment_methods', encrypt($package->id)) }}" type="submit" class="btn btn-primary" >{{translate('Purchase This Package')}}</a>
                                    @else
                                        <button type="submit" onclick="loginModal()" class="btn btn-primary" >{{translate('Purchase This Package')}}</button>
                                    @endif
                                @else
                                    <a href="javascript:void(0);" class="btn btn-light" ><del>{{translate('Purchase This Package')}}</del></a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@section('modal')
    @include('modals.login_modal')
    @include('modals.package_update_alert_modal')
@endsection

@section('script')
<script type="text/javascript">

	// Login alert
    function loginModal(){
        $('#LoginModal').modal();
    }

    // Package update alert
    function package_update_alert(){
      $('.package_update_alert_modal').modal('show');
    }

</script>
@endsection
