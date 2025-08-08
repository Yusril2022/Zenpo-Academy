@extends('backend.admin.master')

@section('content')

<div class="page-content">
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
        <!-- Total Students Card -->
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Total Students</p>
                            <h4 class="my-1 text-info">2</h4>
                            <p class="mb-0 font-13">+5% from last week</p>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i class='bx bxs-user'></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Materials Card -->
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Total Materials</p>
                            <h4 class="my-1 text-success">1</h4>
                            <p class="mb-0 font-13">+3.5% from last week</p>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class='bx bxs-book'></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Tests Card -->
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-danger">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Total Tests</p>
                            <h4 class="my-1 text-danger">2</h4>
                            <p class="mb-0 font-13">+7% from last week</p>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto"><i class='bx bxs-file-earmark'></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Tests Card -->
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Pending Tests</p>
                            <h4 class="my-1 text-warning">1</h4>
                            <p class="mb-0 font-13">Pending tests yet to be completed by students</p>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class='bx bx-hourglass'></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div><!--end row-->

    <div class="row">
        <!-- Materials Overview -->
        <div class="col-12 col-lg-8 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header">
                    <h6 class="mb-0">Materials Overview</h6>
                </div>
                <div class="card-body">
                    <p>No materials available yet.</p>
                </div>
            </div>
        </div>

        <!-- Tests Overview -->
        <div class="col-12 col-lg-4 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header">
                    <h6 class="mb-0">Test Overview</h6>
                </div>
                <div class="card-body">
                    <p>No tests assigned yet.</p>
                </div>
            </div>
        </div>
    </div><!--end row-->

    <!-- Test Completion Progress Bar (Chart) -->
    <div class="row">
        <div class="col-12 col-lg-8 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="mb-0">Fukushuu Overview</h6>
                        </div>
                        <div class="dropdown ms-auto">
                            <a class="dropdown-toggle dropdown-toggle-nocaret" href="#"
                                data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                                <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container-1">
                        <!-- Placeholder Chart -->
                        <canvas id="chart1"></canvas>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-md-3 row-cols-xl-3 g-0 row-group text-center border-top">
                    <div class="col">
                        <div class="p-3">
                            <h5 class="mb-0">45</h5>
                            <small class="mb-0">Total Fukushuu Created <span> <i class="bx bx-up-arrow-alt align-middle"></i> 10%</span></small>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3">
                            <h5 class="mb-0">12</h5>
                            <small class="mb-0">Fukushuu with Active Participants <span> <i class="bx bx-up-arrow-alt align-middle"></i> 5%</span></small>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3">
                            <h5 class="mb-0">120</h5>
                            <small class="mb-0">Students Enrolled <span> <i class="bx bx-up-arrow-alt align-middle"></i> 8%</span></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Trending Students -->
        <div class="col-12 col-lg-4 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="mb-0">Top Scoring Students</h6>
                        </div>
                        <div class="dropdown ms-auto">
                            <a class="dropdown-toggle dropdown-toggle-nocaret" href="#"
                                data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                                <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container-2">
                        <!-- Placeholder chart -->
                        <canvas id="chart2"></canvas>
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center border-top">
                        Yusril Mubaroq <span class="badge bg-success rounded-pill">98%</span>
                    </li>
                    <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">
                        Syaeful Bachtiar <span class="badge bg-danger rounded-pill">95%</span>
                    </li>
                    <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">
                        Aisyah Fitri <span class="badge bg-warning rounded-pill">90%</span>
                    </li>
                    <li class="list-group-item d-flex bg-transparent justify-content-between align-items-center">
                        Anwar Hilman <span class="badge bg-primary rounded-pill">88%</span>
                    </li>
                </ul>
            </div>
        </div>


    </div>

    @endsection

    @section('scripts')
    <script>
        var ctx = document.getElementById('testCompletionChart').getContext('2d');
        var testCompletionChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Test 1', 'Test 2'], // Example test labels
                datasets: [{
                    label: 'Test Completion',
                    data: [75, 50], // Example data, replace with real values based on your logic
                    backgroundColor: ['#4caf50', '#ff9800'],
                    borderColor: ['#388e3c', '#f57c00'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @endsection