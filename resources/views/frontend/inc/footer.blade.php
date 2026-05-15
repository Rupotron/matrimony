<footer class="aiz-footer fs-13 mt-auto text-white fw-400 pt-5" style="background: #17131b;">
    <style>
        .bb-footer-hero {
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 8px;
            background: rgba(255,255,255,.04);
            padding: 28px;
        }
        .bb-footer-logo {
            max-height: 74px;
            border-radius: 8px;
            background: #fff;
            padding: 6px;
        }
        .bb-footer-card {
            height: 100%;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 8px;
            background: rgba(255,255,255,.045);
            padding: 22px;
            transition: transform .2s ease, background .2s ease;
        }
        .bb-footer-card:hover {
            transform: translateY(-4px);
            background: rgba(255,255,255,.075);
        }
        .bb-footer-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(233, 30, 99, .16);
            color: #ff6ea8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }
        .bb-footer-pill {
            display: inline-flex;
            align-items: center;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 999px;
            padding: 8px 13px;
            margin: 4px;
            color: rgba(255,255,255,.78);
        }
    </style>
    <div class="container">

        <div class="bb-footer-hero mb-5">
            <div class="row align-items-center">
                <div class="col-lg-7 text-center text-lg-left mb-4 mb-lg-0">
                    <div class="logo mb-3">
                    <a href="{{ route('home') }}" class="d-inline-block py-15px">
                        @if(get_setting('footer_logo') != null)
                            <img src="{{ uploaded_asset(get_setting('footer_logo')) }}" alt="{{ env('APP_NAME') }}" class="bb-footer-logo mw-100">
                        @else
                            <img src="{{ static_asset('assets/img/bibaho-bondhon-logo.jpeg') }}" alt="{{ env('APP_NAME') }}" class="bb-footer-logo mw-100">
                        @endif
                    </a>
                </div>
                    <h3 class="fw-700 mb-2">{{ get_setting('website_name') }}</h3>
                    <div class="text-primary fw-600 mb-3">{{ get_setting('site_motto') }}</div>
                    <div class="opacity-70 fs-14">
                    {!! get_setting('about_us_description') !!}
                </div>
                </div>
                <div class="col-lg-5 text-center text-lg-right">
                    <span class="bb-footer-pill"><i class="las la-user-check mr-2"></i>{{ translate('Verified Profiles') }}</span>
                    <span class="bb-footer-pill"><i class="las la-lock mr-2"></i>{{ translate('Privacy First') }}</span>
                    <span class="bb-footer-pill"><i class="las la-heart mr-2"></i>{{ translate('Meaningful Matches') }}</span>
                </div>
            </div>
        </div>

        @if (get_setting('footer_address') != null || get_setting('footer_website') != null || get_setting('footer_email') != null || get_setting('footer_phones') != null)
        <div class="mb-5">
            <h4 class="text-uppercase text-primary fs-14 border-bottom border-primary pb-4 mb-4">{{ translate('Contacts') }}</h4>
            <div class="row gutters-15">
                @if (get_setting('footer_address') != null)
                <div class="col-lg-6 mb-4">
                    <div class="bb-footer-card">
                        <span class="bb-footer-icon"><i class="las la-map-marker-alt la-2x"></i></span>
                        <h5 class="text-white fs-16 fw-700 mb-3">{{ translate('Our Offices') }}</h5>
                        <div class="opacity-75 lh-1-8">{!! get_setting('footer_address') !!}</div>
                    </div>
                </div>
                @endif
                @if (get_setting('footer_website') != null)
                <div class="col-lg col-md-6 mb-4">
                    <div class="bb-footer-card">
                        <span class="bb-footer-icon"><i class="las la-globe la-2x"></i></span>
                        <h5 class="text-white fs-16 fw-700 mb-3">{{ translate('Website') }}</h5>
                        <div class="opacity-75">{{ get_setting('footer_website') }}</div>
                    </div>
                </div>
                @endif
                @if (get_setting('footer_email') != null)
                <div class="col-lg col-md-6 mb-4">
                    <div class="bb-footer-card">
                        <span class="bb-footer-icon"><i class="las la-envelope la-2x"></i></span>
                        <h5 class="text-white fs-16 fw-700 mb-3">{{ translate('Email') }}</h5>
                        <div class="opacity-75">{{ get_setting('footer_email') }}</div>
                    </div>
                </div>
                @endif
                @if (get_setting('footer_phones') != null)
                <div class="col-lg col-md-6 mb-4">
                    <div class="bb-footer-card">
                        <span class="bb-footer-icon"><i class="las la-phone la-2x"></i></span>
                        <h5 class="text-white fs-16 fw-700 mb-3">{{ translate('Phone') }}</h5>
                        @foreach (json_decode(get_setting('footer_phones'), true) as $key => $value)
                            <div class="opacity-75">{{ $value }}</div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        <div class="row no-gutters">
            @if ( !empty(get_setting('widget_one_labels')) )
            <div class="col-xl col-md-6 mb-4">
                <h4 class="text-uppercase text-primary fs-14 border-bottom border-primary pb-4 mb-4">{{ get_setting('widget_one_title') }}</h4>
                <div>
                    <ul class="list-unstyled">
                        @foreach (json_decode( get_setting('widget_one_labels'), true) as $key => $value)
                            <li class="my-3">
                                <a href="{{ json_decode( get_setting('widget_one_links'), true)[$key] }}" class="text-reset opacity-60">{{ $value }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @if ( !empty(get_setting('widget_two_labels')) )
            <div class="col-xl col-md-6 mb-4">
                <h4 class="text-uppercase text-primary fs-14 border-bottom border-primary pb-4 mb-4">{{ get_setting('widget_two_title') }}</h4>
                <div>
                    <ul class="list-unstyled">
                        @foreach (json_decode( get_setting('widget_two_labels'), true) as $key => $value)
                            <li class="my-3">
                                <a href="{{ json_decode( get_setting('widget_two_links'), true)[$key] }}" class="text-reset opacity-60">{{ $value }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @if ( !empty(get_setting('widget_three_labels')) )
            <div class="col-xl col-md-6 mb-4">
                <h4 class="text-uppercase text-primary fs-14 border-bottom border-primary pb-4 mb-4">{{ get_setting('widget_three_title') }}</h4>
                <div>
                    <ul class="list-unstyled">
                        @foreach (json_decode( get_setting('widget_three_labels'), true) as $key => $value)
                            <li class="my-3">
                                <a href="{{ json_decode( get_setting('widget_three_links'), true)[$key] }}" class="text-reset opacity-60">{{ $value }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @if ( !empty(get_setting('widget_mobile_app_title')) )
            <div class="col-xl col-md-6 mb-4">
                <h4 class="text-uppercase text-primary fs-14 border-bottom border-primary pb-4 mb-4">{{ get_setting('widget_mobile_app_title') }}</h4>
                <div class="mb-3">
                    <a href="{{ get_setting('footer_play_store_link') }}">
                        <img src="{{ uploaded_asset(get_setting('footer_play_store_img')) }}" height="50">
                    </a>
                </div>
                <div class="mb-3">
                    <a href="{{ get_setting('footer_app_store_link') }}">
                        <img src="{{ uploaded_asset(get_setting('footer_app_store_img')) }}" height="50">
                    </a>
                </div>
            </div>
            @endif
        </div>

        <div class="border-top border-primary pt-4 pb-7 pb-xl-4">
            <div class="row">
                <div class="col-lg-6">
                    <div class="lh-1">
                        {!! get_setting('footer_copyright_text') !!}
                    </div>
                </div>
                @if(get_setting('show_social_links') == 'on')
                <div class="col-lg-6">
                    <div class="text-left text-lg-right">
                        <ul class="list-inline social colored mb-0">
                            @if ( !empty(get_setting('facebook_link')) )
                                <li class="list-inline-item">
                                    <a href="{{ get_setting('facebook_link') }}" target="_blank" class="facebook"><i class="lab la-facebook-f"></i></a>
                                </li>
                            @endif
                            @if ( !empty(get_setting('twitter_link')) )
                            <li class="list-inline-item">
                                <a href="{{ get_setting('twitter_link') }}" target="_blank" class="twitter"><i class="lab la-twitter"></i></a>
                            </li>
                            @endif
                            @if ( !empty(get_setting('instagram_link')) )
                            <li class="list-inline-item">
                                <a href="{{ get_setting('instagram_link') }}" target="_blank" class="instagram"><i class="lab la-instagram"></i></a>
                            </li>
                            @endif
                            @if ( !empty(get_setting('youtube_link')) )
                            <li class="list-inline-item">
                                <a href="{{ get_setting('youtube_link') }}" target="_blank" class="youtube"><i class="lab la-youtube"></i></a>
                            </li>
                            @endif
                            @if ( !empty(get_setting('linkedin_link')) )
                            <li class="list-inline-item">
                                <a href="{{ get_setting('linkedin_link') }}" target="_blank" class="linkedin"><i class="lab la-linkedin-in"></i></a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
                @endif
            </div>
        </div>

    </div>
</footer>

<div class="aiz-mobile-bottom-nav d-xl-none fixed-bottom bg-white shadow-lg border-top rounded-top" style="box-shadow: 0px -1px 10px rgb(0 0 0 / 15%)!important; ">
    <div class="row align-items-center gutters-5 text-center">
        <div class="col">
            <a href="{{ route('home') }}" class="text-reset d-block flex-grow-1 text-center py-2">
                <i class="las la-home fs-18 opacity-60 {{ areActiveRoutes(['home'],'opacity-100')}}"></i>
                <span class="d-block fs-10 opacity-60 {{ areActiveRoutes(['home'],'opacity-100 fw-600')}}">{{ translate('Home') }}</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('frontend.notifications') }}" class="text-reset d-block flex-grow-1 text-center py-2">
                <span class="d-inline-block position-relative px-2">
                    <i class="las la-bell fs-18 opacity-60 {{ areActiveRoutes(['frontend.notifications'],'opacity-100')}}"></i>
                    @if(Auth::check() && Auth::user()->user_type == 'member')
                        @php
                            $unseen_notification = \App\Models\Notification::where('notifiable_id',Auth()->user()->id)->where('read_at',null)->count();
                        @endphp
                        @if($unseen_notification > 0)
                            <span class="badge badge-sm badge-circle badge-primary position-absolute absolute-top-right">{{ $unseen_notification }}</span>
                        @endif
                    @endif
                </span>
                <span class="d-block fs-10 opacity-60 {{ areActiveRoutes(['frontend.notifications'],'opacity-100 fw-600')}}">{{ translate('Notifications') }}</span>
            </a>
        </div>
        <div class="col">
          <a href="{{ route('all.messages') }}" class="text-reset d-block flex-grow-1 text-center py-2 {{ areActiveRoutes(['all.messages'],'opacity-100')}}">
              <span class="d-inline-block position-relative px-2">
                  <i class="las la-comment-dots fs-18 opacity-60 {{ areActiveRoutes(['all.messages'],'opacity-100')}}"></i>
                    @if(Auth::check() && Auth::user()->user_type == 'member')
                        @php
                            $unseen_chat_thread_count = count(chat_threads());
                        @endphp
                        @if($unseen_chat_thread_count > 0)
                            <span class="badge badge-sm badge-circle badge-primary position-absolute absolute-top-right">{{ $unseen_chat_thread_count }}</span>
                        @endif
                    @endif
              </span>
              <span class="d-block fs-10 opacity-60 {{ areActiveRoutes(['all.messages'],'opacity-100 fw-600')}}">{{ translate('Messages') }}</span>
          </a>
        </div>
        @if (Auth::check())
            @if(Auth::user()->user_type == 'member')
                <div class="col">
                    <a href="javascript:void(0)" class="text-reset d-block flex-grow-1 text-center py-2 mobile-side-nav-thumb" data-toggle="class-toggle" data-target=".aiz-mobile-side-nav">
                        <span class="d-block mx-auto mb-1 opacity-60">
                            <img src="{{ uploaded_asset(Auth::user()->photo)}}" class="rounded-circle size-20px" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                        </span>
                        <span class="d-block fs-10 opacity-60">{{ translate('Account') }}</span>
                    </a>
                </div>
            @else
                <div class="col">
                    <a href="{{ route('admin.dashboard') }}" class="text-reset d-block flex-grow-1 text-center py-2">
                        <span class="d-block mx-auto mb-1 opacity-60">
                            <img src="{{ uploaded_asset(Auth::user()->photo)}}" class="rounded-circle size-20px" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                        </span>
                        <span class="d-block fs-10 opacity-60">{{ translate('Account') }}</span>
                    </a>
                </div>
            @endif
        @else
            <div class="col">
                <a href="{{ route('login') }}" class="text-reset d-block flex-grow-1 text-center py-2">
                    <span class="d-block mx-auto mb-1 opacity-60 {{ areActiveRoutes(['login'],'opacity-100')}}">
                        <img src="{{ static_asset('assets/img/avatar-place.png') }}" class="rounded-circle size-20px">
                    </span>
                    <span class="d-block fs-10 opacity-60 {{ areActiveRoutes(['login'],'opacity-100 fw-600')}}">{{ translate('Account') }}</span>
                </a>
            </div>
        @endif
    </div>
</div>

@if (Auth::check() && Auth::user()->user_type == 'member')
    <div class="aiz-mobile-side-nav collapse-sidebar-wrap sidebar-xl d-xl-none z-1035">
        <div class="overlay dark c-pointer overlay-fixed" data-toggle="class-toggle" data-target=".aiz-mobile-side-nav" data-same=".mobile-side-nav-thumb"></div>
        <div class="collapse-sidebar bg-white">
            @include('frontend.member.sidebar')
        </div>
    </div>
@endif
