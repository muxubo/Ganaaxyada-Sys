@extends('master_dashboard')
@section('admin')
    @php
        use App\Models\Sections;
        use App\Models\ObjectiveDetails;

        $forumId = session('selected_forum_id');

        if (!$forumId) {
            $notification = [
                'toastr' => 'No forum selected.',
                'alert-type' => 'error',
            ];
            redirect()->route('dashboard')->with($notification)->send();
            exit();
        }

        $sections = Sections::whereHas('objectiveDetails', function ($q) use ($forumId) {
            $q->whereHas('objective', function ($sub) use ($forumId) {
                $sub->where('forum_id', $forumId);
            });
        })->get();

        $labels = [];
        $zero = $twentyFive = $fifty = $seventyFive = $hundred = [];

        foreach ($sections as $section) {
            $details = ObjectiveDetails::where('section_id', $section->id)
                ->whereHas('objective', function ($q) use ($forumId) {
                    $q->where('forum_id', $forumId);
                })
                ->get();

            $labels[] = $section->name . ' (' . $details->count() . ' tasks)';
            $zero[] = $details->where('progress', 0)->count();
            $twentyFive[] = $details->where('progress', 25)->count();
            $fifty[] = $details->where('progress', 50)->count();
            $seventyFive[] = $details->where('progress', 75)->count();
            $hundred[] = $details->where('progress', 100)->count();
        }

        // Prepare data for doughnut chart (simple summary)
        $simpleLabels = ['Not Started', 'In Progress', 'Completed'];
        $simpleData = [
            array_sum($zero),
            array_sum($twentyFive) + array_sum($fifty) + array_sum($seventyFive),
            array_sum($hundred),
        ];
        $simpleColors = ['#e74c3c', '#3498db', '#2ecc71'];
    @endphp
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Dashboard</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Dashboard</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                @error('name')
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="mdi mdi-block-helper me-2"></i>
                                        {{ $message }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @enderror
                                <div
                                    class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3">
                                    <!-- Start and End Date -->
                                    <div class="d-flex gap-2">
                                        <!-- <input type="date" class="form-control" id="start_date">
                                                        <input type="date" class="form-control" id="end_date"> -->
                                        <h4>Chart Analytics</h4>
                                    </div>

                                    <!-- Meeting & Section Selects + Clear Button -->
                                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-2"
                                        style="max-width: 600px;">
                                        <select class="form-control me-md-2" id="meeting_select">
                                            <option disabled selected value="">Select Meeting</option>
                                            @foreach ($meetings as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }} -
                                                    {{ $item->year }}</option>
                                            @endforeach
                                        </select>

                                        <select class="form-select me-md-2 " id="section_select">
                                            <option value="">All Sections</option>

                                            @foreach ($departments as $department)
                                                @if ($department->sections->count())
                                                    <optgroup label="{{ $department->name }}">
                                                        @foreach ($department->sections as $section)
                                                            <option value="{{ $section->id }}"
                                                                {{ request('section_id') == $section->id ? 'selected' : '' }}>
                                                                {{ $section->name }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            @endforeach
                                        </select>

                                        <a href="{{ route('home') }}" class="btn btn-danger btn-sm" style="height: 37px;"
                                            title="Clear">
                                            <i class="mdi mdi-broom fs-4"></i>
                                        </a>
                                    </div>
                                </div>


                                <div class="table-responsive">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-8">
                        <div class="card">
                            <div class="card-body">
                                <!-- <h4 class="card-title">kjdakdadaf</h4> -->
                                <!--
                                                   <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3">

                                                
                                                    <div class="d-flex flex-wrap gap-2">
                                                        
                                                    </div>

                                                
                                                    <div class="d-flex flex-column flex-md-row justify-content-end w-100" style="max-width: 600px;">
                                                        
                                                       <input type="date" class="form-control mb-2 mb-md-0 me-md-2" id="start_date" name="start_date">
                                                       <input type="date" class="form-control mb-2 mb-md-0 me-md-2" id="start_date" name="start_date">
                                                    </div>

                                                </div> -->
                                <canvas id="progressBreakdownChart" height="150"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="card">
                            <div class="card-body">
                                <!-- <h4 class="card-title">kjdakdadaf</h4> -->
                                <!--
                                                   <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3">

                                                
                                                    <div class="d-flex flex-wrap gap-2">
                                                        
                                                    </div>

                                                
                                                    <div class="d-flex flex-column flex-md-row justify-content-end w-100" style="max-width: 600px;">
                                                        
                                                       <input type="date" class="form-control mb-2 mb-md-0 me-md-2" id="start_date" name="start_date">
                                                       <input type="date" class="form-control mb-2 mb-md-0 me-md-2" id="start_date" name="start_date">
                                                    </div>

                                                </div> -->
                                <canvas id="simpleProgressChart" height="150"></canvas>
                            </div>
                        </div>
                    </div>
                </div>



            </div>

        </div>
        <!-- End Page-content -->

        @include('body.footer')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!--
    <script>
        // Original Stacked Bar Chart setup
        const labels = @json($labels);

        const progressData = {
            '0%': @json($zero),
            '25%': @json($twentyFive),
            '50%': @json($fifty),
            '75%': @json($seventyFive),
            '100%': @json($hundred),
        };

        const progressColors = {
            '0%': '#e74c3c',
            '25%': '#f1c40f',
            '50%': '#e67e22',
            '75%': '#3498db',
            '100%': '#2ecc71',
        };

        const datasets = Object.keys(progressData).map(label => ({
            label: label,
            data: progressData[label],
            backgroundColor: progressColors[label],
            borderWidth: 1,
            borderColor: '#fff',
        }));

        const ctx = document.getElementById('progressBreakdownChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: ctx => `${ctx.dataset.label}: ${ctx.raw} activities`
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Activities'
                        }
                    },
                    y: {
                        stacked: true,
                        title: {
                            display: true,
                            text: 'Sections'
                        }
                    }
                }
            }
        });


        // Doughnut chart for simple progress summary
        const simpleCtx = document.getElementById('simpleProgressChart').getContext('2d');
        const simpleLabels = @json($simpleLabels);
        const simpleData = @json($simpleData);
        const simpleColors = @json($simpleColors);

        const simpleChart = new Chart(simpleCtx, {
            type: 'doughnut',
            data: {
                labels: simpleLabels,
                datasets: [{
                    label: 'Summary Progress',
                    data: simpleData,
                    backgroundColor: simpleColors,
                    borderColor: '#fff',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const dataArr = context.dataset.data;
                                const total = dataArr.reduce((a, b) => a + b, 0);
                                const percentage = total ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} activities (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });


        // Update charts when filters change
        const meetingSelect = document.getElementById('meeting_select');
        const sectionSelect = document.getElementById('section_select');

        meetingSelect.addEventListener('change', fetchFilteredChartData);
        sectionSelect.addEventListener('change', fetchFilteredChartData);

        function fetchFilteredChartData() {
            const meetingId = meetingSelect.value;
            const sectionId = sectionSelect.value;

            if (!meetingId || !sectionId) return;

            fetch(`/objectives/by-meeting-and-section?meeting_id=${meetingId}&section_id=${sectionId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    // Update stacked bar chart
                    myChart.data.labels = data.labels;
                    myChart.data.datasets[0].data = data.zero;
                    myChart.data.datasets[1].data = data.twentyFive;
                    myChart.data.datasets[2].data = data.fifty;
                    myChart.data.datasets[3].data = data.seventyFive;
                    myChart.data.datasets[4].data = data.hundred;
                    myChart.update();

                    // Update simple doughnut chart data (Not Started, In Progress, Completed)
                    const notStarted = data.zero.reduce((a, b) => a + b, 0);
                    const inProgress = data.twentyFive.reduce((a, b) => a + b, 0) + data.fifty.reduce((a, b) => a + b,
                        0) + data.seventyFive.reduce((a, b) => a + b, 0);
                    const completed = data.hundred.reduce((a, b) => a + b, 0);

                    simpleChart.data.datasets[0].data = [notStarted, inProgress, completed];
                    simpleChart.update();
                })
                .catch(err => {
                    console.error('Fetch chart error:', err);
                });
        }
    </script> -->


    <script>
        // Original Stacked Bar Chart setup
        const labels = @json($labels);

        const progressData = {
            '0%': @json($zero),
            '25%': @json($twentyFive),
            '50%': @json($fifty),
            '75%': @json($seventyFive),
            '100%': @json($hundred),
        };

        const progressColors = {
            '0%': '#e74c3c',
            '25%': '#f1c40f',
            '50%': '#e67e22',
            '75%': '#3498db',
            '100%': '#2ecc71',
        };

        const datasets = Object.keys(progressData).map(label => ({
            label: label,
            data: progressData[label],
            backgroundColor: progressColors[label],
            borderWidth: 1,
            borderColor: '#fff',
        }));

        const ctx = document.getElementById('progressBreakdownChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: ctx => `${ctx.dataset.label}: ${ctx.raw} activities`
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Activities'
                        }
                    },
                    y: {
                        stacked: true,
                        title: {
                            display: true,
                            text: 'Sections'
                        }
                    }
                },
                onClick: (event, elements) => {
                    if (elements.length > 0) {
                        const datasetIndex = elements[0].datasetIndex;
                        const index = elements[0].index;

                        const sectionLabel = myChart.data.labels[index]; // e.g. "QAYBTA IT-GA (3 tasks)"
                        const sectionName = sectionLabel.split(' (')[0]; // Remove " (3 tasks)"
                        const progressLabel = myChart.data.datasets[datasetIndex].label; // e.g. "25%"
                        const progressValue = parseInt(progressLabel.replace('%', ''));

                        const url =
                            `/activities/by-section-progress?section=${encodeURIComponent(sectionName)}&progress=${progressValue}`;
                        window.location.href = url;
                    }
                }
            }
        });

        // Doughnut chart for simple progress summary
        const simpleCtx = document.getElementById('simpleProgressChart').getContext('2d');
        const simpleLabels = @json($simpleLabels);
        const simpleData = @json($simpleData);
        const simpleColors = @json($simpleColors);

        const simpleChart = new Chart(simpleCtx, {
            type: 'doughnut',
            data: {
                labels: simpleLabels,
                datasets: [{
                    label: 'Summary Progress',
                    data: simpleData,
                    backgroundColor: simpleColors,
                    borderColor: '#fff',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const dataArr = context.dataset.data;
                                const total = dataArr.reduce((a, b) => a + b, 0);
                                const percentage = total ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} activities (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        // Update charts when filters change
        const meetingSelect = document.getElementById('meeting_select');
        const sectionSelect = document.getElementById('section_select');

        meetingSelect.addEventListener('change', fetchFilteredChartData);
        sectionSelect.addEventListener('change', fetchFilteredChartData);

        function fetchFilteredChartData() {
            const meetingId = meetingSelect.value;
            const sectionId = sectionSelect.value;

            if (!meetingId || !sectionId) return;

            fetch(`/objectives/by-meeting-and-section?meeting_id=${meetingId}&section_id=${sectionId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    // Update stacked bar chart
                    myChart.data.labels = data.labels;
                    myChart.data.datasets[0].data = data.zero;
                    myChart.data.datasets[1].data = data.twentyFive;
                    myChart.data.datasets[2].data = data.fifty;
                    myChart.data.datasets[3].data = data.seventyFive;
                    myChart.data.datasets[4].data = data.hundred;
                    myChart.update();

                    // Update simple doughnut chart data (Not Started, In Progress, Completed)
                    const notStarted = data.zero.reduce((a, b) => a + b, 0);
                    const inProgress = data.twentyFive.reduce((a, b) => a + b, 0) + data.fifty.reduce((a, b) => a + b,
                        0) + data.seventyFive.reduce((a, b) => a + b, 0);
                    const completed = data.hundred.reduce((a, b) => a + b, 0);

                    simpleChart.data.datasets[0].data = [notStarted, inProgress, completed];
                    simpleChart.update();
                })
                .catch(err => {
                    console.error('Fetch chart error:', err);
                });
        }
    </script>
@endsection
