
@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>
        <div class="d-flex align-items-center py-2 px-4 bg-light rounded-3 border">
            <div class="bi-house-fill me-3 fs-1"></div>
            <h4 class="mb-0">Well done! this is {{ $pageTitle }}.</h4>
        </div>
    </div>

    <div class="container mt-4 mb-5">
        <div class="border rounded-3 p-3 bg-white mb-4">
            <h5>Jumlah Karyawan per Posisi</h5>
            <canvas id="employeeChart"></canvas>
        </div>

        <div class="border rounded-3 p-3 bg-white">
            <h5>Jumlah Karyawan per Kelompok Umur</h5>
            <canvas id="ageChart"></canvas>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        new Chart(document.getElementById('employeeChart'), {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($counts),
                }],
            },
        });

        new Chart(document.getElementById('ageChart'), {
            type: 'doughnut',
            data: {
                labels: @json($ageLabels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($ageCounts),
                }],
            },
        });
    </script>
@endpush
