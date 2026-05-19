@extends('backend.layouts.app')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filter Periode</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="date_start" class="form-label">{{ tr('date_start') }}</label>
                    <input type="date" id="date_start" name="date_start" class="form-control"
                        value="{{ request('date_start', $dateStart ?? '') }}">
                </div>
                <div class="col-md-5">
                    <label for="date_end" class="form-label">{{ tr('date_end') }}</label>
                    <input type="date" id="date_end" name="date_end" class="form-control"
                        value="{{ request('date_end', $dateEnd ?? '') }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bx bx-filter-alt me-1"></i>{{ tr('filter') }}
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary w-100">
                        <i class="bx bx-reset me-1"></i>{{ tr('reset') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">{{ tr('daily_visitors') }}</h5>
            <span class="text-muted small">
                {{ $dateStart ? \Carbon\Carbon::parse($dateStart)->format('d M Y') : 'All' }}
                -
                {{ $dateEnd ? \Carbon\Carbon::parse($dateEnd)->format('d M Y') : 'All' }}
            </span>
        </div>
        <div class="card-body">
            <div id="dailyVisitorsChart" style="height: 350px;"></div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const options = {
                chart: {
                    type: 'area',
                    height: 350,
                    toolbar: {
                        show: false
                    },
                },
                series: [{
                    name: 'Visitors',
                    data: @json($totals)
                }],
                xaxis: {
                    categories: @json($dates),
                    labels: {
                        rotate: -45,
                        formatter: function(value) {
                            const d = new Date(value);
                            return d.toLocaleDateString('en-US', {
                                day: 'numeric',
                                month: 'short'
                            });
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: '{{ tr("total_visitors") }}'
                    },
                    min: 0,
                    forceNiceScale: true,
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.5,
                        opacityTo: 0.1,
                    }
                },
                colors: ['#2563eb'],
                tooltip: {
                    x: {
                        format: 'yyyy-MM-dd'
                    },
                    y: {
                        formatter: (val) => `${val} visitors`
                    }
                }
            };

            new ApexCharts(document.querySelector("#dailyVisitorsChart"), options).render();
        });
    </script>
@endpush
