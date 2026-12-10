@extends('layouts.admin')
@section('content')
    <div class="container-fluid space-y-4" style="max-width:100%;">

        {{-- Welcome banner (Pulse-UI WelcomeBannerCard) --}}
        <div class="pulse-card relative overflow-hidden p-4 sm:p-6">
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-[#9dabbe]">{{__('Welcome back').','}}</p>
                    <h1 class="mt-1 text-xl lg:text-2xl font-semibold tracking-tight text-[#f8fafc]">{{Auth::user()->name}}</h1>
                    <p class="mt-1.5 text-sm text-[#9dabbe]">{{__('Measure your advertising ROI and report website traffic.')}}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-2 h-8 rounded-lg bg-[rgba(78,128,238,0.15)] border border-[rgba(78,128,238,0.3)] px-3 text-sm font-medium text-[#6c94f1]">
                        <x-ui.icon name="dashboard" class="w-4 h-4" stroke="currentColor"/>
                        {{__('Dashboard')}}
                    </span>
                </div>
            </div>
            <div class="absolute -right-16 -top-24 h-64 w-64 rounded-full bg-[#4e80ee]/15 blur-3xl" aria-hidden="true"></div>
        </div>

        {{-- Stats (Pulse-UI stat cards) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @php
                $statCards = [
                    ['movie', __('Movies'), $data['movie']],
                    ['tv-2', __('TV Shows'), $data['tv']],
                    ['calendar', __('Episodes'), $data['episode']],
                    ['people', __('Peoples'), $data['people']],
                    ['document', __('Genres'), $data['genre']],
                    ['flag', __('Reports'), $data['report']],
                    ['user', __('Users'), $data['user']],
                ];
            @endphp
            @foreach ($statCards as $card)
                <div class="pulse-card group flex items-center gap-x-4 p-4 sm:p-5">
                    <div class="flex w-11 h-11 shrink-0 items-center justify-center rounded-lg bg-[rgba(78,128,238,0.12)] text-[#4e80ee] ring-1 ring-inset ring-white/5 transition-colors group-hover:bg-[rgba(78,128,238,0.2)]">
                        <x-ui.icon name="{{ $card[0] }}" class="w-5 h-5" stroke="currentColor"/>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm text-[#9dabbe] truncate">{{ $card[1] }}</p>
                        <h3 class="mt-0.5 text-2xl font-semibold text-[#f8fafc]">{{ $card[2] }}</h3>
                    </div>
                </div>
            @endforeach
        </div>

        @if($data['visitors'])
        {{-- Chart card (Pulse-UI SalesOverview) --}}
        <div class="pulse-card p-4 sm:p-6">
            <div class="grid auto-rows-min items-start gap-1 pb-4">
                <h2 class="text-base leading-snug font-medium text-[#f8fafc]">{{__('Visitors overview')}}</h2>
                <p class="text-sm text-[#9dabbe]">{{__('Page views, sessions and bounce rate from Google Analytics')}}</p>
            </div>
            <div id="home-chart"></div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 py-1 mt-4">

                <div class="flex items-center gap-x-4">
                    <div class="flex w-11 h-11 shrink-0 items-center justify-center rounded-lg bg-white/5 text-[#4e80ee]">
                        <x-ui.icon name="chart-doth" class="w-5 h-5" stroke="currentColor"/>
                    </div>
                    <div>
                        <div class="text-sm text-[#9dabbe]">{{__('Page Views')}}</div>
                        <h3 class="mt-0.5 text-xl font-semibold text-[#f8fafc]">
                            {{$data['pageViews']}}
                        </h3>
                    </div>
                </div>
                <div class="flex items-center gap-x-4">
                    <div class="flex w-11 h-11 shrink-0 items-center justify-center rounded-lg bg-white/5 text-emerald-400">
                        <x-ui.icon name="user-report" class="w-5 h-5" stroke="currentColor"/>
                    </div>
                    <div>
                        <div class="text-sm text-[#9dabbe]">{{__('Sessions')}}</div>
                        <h3 class="mt-0.5 text-xl font-semibold text-[#f8fafc]">
                            {{$data['sessions']}}
                        </h3>
                    </div>
                </div>
                <div class="flex items-center gap-x-4">
                    <div class="flex w-11 h-11 shrink-0 items-center justify-center rounded-lg bg-white/5 text-amber-400">
                        <x-ui.icon name="refresh-2" class="w-5 h-5" stroke="currentColor"/>
                    </div>
                    <div>
                        <div class="text-sm text-[#9dabbe]">{{__('Bounce Rate')}}</div>
                        <h3 class="mt-0.5 text-xl font-semibold text-[#f8fafc]">
                            {{floor($data['bounceRate']*100).' %'}}
                        </h3>
                    </div>
                </div>
                <div class="flex items-center gap-x-4">
                    <div class="flex w-11 h-11 shrink-0 items-center justify-center rounded-lg bg-white/5 text-[#c084fc]">
                        <x-ui.icon name="chart-up" class="w-5 h-5" stroke="currentColor"/>
                    </div>
                    <div>
                        <div class="text-sm text-[#9dabbe]">{{__('New Sessions')}}</div>
                        <h3 class="mt-0.5 text-xl font-semibold text-[#f8fafc]">
                            {{$data['newSessions']}}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Popular pages (Pulse-UI TopCategories) --}}
        @if(isset($data['popular']))
            <div class="pulse-card p-4 sm:p-6">
                <div class="grid auto-rows-min items-start gap-1 pb-4 border-b border-white/10">
                    <h2 class="text-base leading-snug font-medium text-[#f8fafc]">{{__('Most Popular')}}</h2>
                    <p class="text-sm text-[#9dabbe]">{{__('Top pages by pageviews')}}</p>
                </div>
                <div class="grow pt-4">
                    <div class="flex flex-col h-full">
                        <div class="grow">
                            <ul class="flex justify-between text-xs text-[#7f8ea8] space-x-2 pb-2">
                                <li>{{__('Page Url')}}</li>
                                <li>{{__('Pageview')}}</li>
                            </ul>
                            @if(count($data['popular'])>0)
                                <ul class="space-y-2 text-sm text-[#e2e8f0] mt-1 mb-2 -mx-2">
                                    @php
                                        $max = $data['popular'][0]['screenPageViews'];
                                    @endphp
                                    @foreach($data['popular'] as $page)
                                        <li class="relative px-3 py-1.5">
                                            <div
                                                class="absolute inset-0 bg-[rgba(78,128,238,0.14)] rounded-md"
                                                aria-hidden="true"
                                                style="width: {{($page['screenPageViews'] / $max) * 100;}}%;"></div>
                                            <div class="relative flex items-center justify-between space-x-10">
                                                <a href="{{'https://'.$page['fullPageUrl']}}" target="_blank"
                                                   class="truncate hover:text-[#4e80ee]">{{$page['fullPageUrl']}}</a>
                                                <div class="text-xs font-medium text-[#9dabbe]">{{$page['screenPageViews']}}</div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @endif

        {{-- Server status (Pulse-UI widget strip) --}}
        <div class="pulse-card p-4 sm:p-5 col-span-full">
            <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-8 gap-3">
                @php
                    $serverChecks = [
                        ['php version', phpversion()],
                        ['allow_url_fopen', ini_get('allow_url_fopen') ? 'Active' : 'Disable'],
                        ['gd Image', extension_loaded('gd') ? 'Active' : 'Disable'],
                        ['Curl', extension_loaded('curl') ? 'Active' : 'Disable'],
                        ['mbstring', extension_loaded('mbstring') ? 'Active' : 'Disable'],
                        ['openssl', extension_loaded('openssl') ? 'Active' : 'Disable'],
                        ['json', extension_loaded('json') ? 'Active' : 'Disable'],
                        ['sqlite / mysql', extension_loaded('pdo_sqlite') || extension_loaded('pdo_mysql') ? 'Active' : 'Disable'],
                    ];
                @endphp
                @foreach ($serverChecks as $check)
                    <div class="rounded-lg bg-white/[0.03] border border-white/10 px-4 py-3">
                        <div class="text-sm font-medium text-[#f8fafc] truncate" title="{{ $check[1] }}">{{ $check[1] }}</div>
                        <div class="text-xs text-[#9dabbe] mt-1">{{ $check[0] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('javascript')

        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <script>
            // Laravel tarafından alınan verileri JavaScript'e aktar
            var newUsersData = @json($data['visitors']);
            var labels = @json($data['date']);
        </script>
        <script>

            var height = '400';

            var options = {
                series: [{
                    name: '{{__('Visitors')}}',
                    data: newUsersData
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'area',
                    height: height,
                    toolbar: {
                        show: false
                    }
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                },
                colors: ['#4e80ee'],
                fill: {
                    colors: ['#4e80ee'],
                    type: 'gradient',
                    gradient: {
                        type: 'vertical',
                        shadeIntensity: 0.15,
                        opacityFrom: 0.3,
                        opacityTo: 0.1,
                        stops: [0, 100]
                    }
                },
                stroke: {
                    curve: 'smooth',
                    show: true,
                    width: 3,
                    colors: ['#4e80ee']
                },
                xaxis: {
                    categories: labels,
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false
                    },
                    offsetX: 0,
                    tickAmount: 3,
                    labels: {
                        rotate: 0,
                        rotateAlways: false,
                        show: true,
                        style: {
                            colors: '#9dabbe',
                            fontSize: '12px'
                        }
                    },
                    crosshairs: {
                        position: 'front',
                        stroke: {
                            color: 'transparent',
                            width: 1,
                            dashArray: 3
                        }
                    },
                    tooltip: {
                        enabled: false,
                        formatter: undefined,
                        offsetY: 0,
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    tickAmount: 5,
                    labels: {
                        show: false
                    }
                },
                states: {
                    normal: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    hover: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    active: {
                        allowMultipleDataPointsSelection: false,
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    }
                },
                tooltip: {
                    theme: 'dark',
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function (val) {
                            return val;
                        }
                    }
                },
                grid: {
                    borderColor: '#1f2533',
                    strokeDashArray: 6,
                    yaxis: {
                        lines: {
                            show: false
                        }
                    },
                    xaxis: {
                        lines: {
                            show: true
                        }
                    }
                },
                markers: {
                    strokeColor: ['#4e80ee'],
                    strokeWidth: 3
                }
            };

            var chart = new ApexCharts(document.querySelector("#home-chart"), options);
            chart.render();

        </script>
    @endpush
@endsection
