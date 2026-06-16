@extends('layouts.app')

@section('title','Dashboard Admin')

@section('content')

<div class="container-fluid dashboard-wrapper">

    {{-- ================= HEADER + FILTER ================= --}}
    <div class="dashboard-header mb-4">

        <div>
            <h4 class="fw-bold mb-1">Dashboard Overview</h4>
            <small class="text-muted">
                Ringkasan data peserta & kunjungan
            </small>
        </div>

        <div class="filter-container">
            <form method="GET" class="d-flex align-items-center gap-2">
                <span class="filter-label">Filter Tahun</span>

                <select name="year"
                        class="form-select filter-select"
                        onchange="this.form.submit()">

                    @for($i = now()->year; $i >= 2023; $i--)
                        <option value="{{ $i }}"
                            {{ $year == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor

                </select>
            </form>
        </div>

    </div>


    {{-- ================= STAT CARDS ================= --}}
    <div class="row g-4 mb-4 row-cols-1 row-cols-md-2 row-cols-lg-4">

        <div class="col">
            <div class="stat-card">
                <div>
                    <div class="stat-title">Total Agenda</div>
                    <div class="stat-value">{{ number_format($totalAgenda) }}</div>
                </div>
                <i class="bi bi-calendar2-week stat-icon"></i>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div>
                    <div class="stat-title">Total Peserta</div>
                    <div class="stat-value">{{ number_format($totalPeserta) }}</div>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div>
                    <div class="stat-title">Pending</div>
                    <div class="stat-value text-warning">
                        {{ number_format($totalPending) }}
                    </div>
                </div>
                <i class="bi bi-hourglass-split stat-icon text-warning"></i>
            </div>
        </div>

        <div class="col">
            <div class="stat-card">
                <div>
                    <div class="stat-title">Disetujui</div>
                    <div class="stat-value text-success">
                        {{ number_format($totalApproved) }}
                    </div>
                </div>
                <i class="bi bi-check-circle stat-icon text-success"></i>
            </div>
        </div>

    </div>


    {{-- ================= CHART SECTION ================= --}}
    <div class="row g-4">

        {{-- Grafik Peserta + Kunjungan --}}
        <div class="col-lg-8">
            <div class="dashboard-card">
                <h6 class="fw-bold mb-3">
                    Statistik Peserta & Kunjungan Tahun {{ $year }}
                </h6>
                <canvas id="statistikChart" height="110"></canvas>
            </div>
        </div>

        {{-- Gender --}}
        <div class="col-lg-4">
            <div class="dashboard-card text-center">
                <h6 class="fw-bold mb-4">
                    Distribusi Jenis Kelamin
                </h6>

                <div class="gender-summary mb-3">
                    <div>
                        <div class="gender-number text-primary">
                            {{ number_format($totalLaki) }}
                        </div>
                        <small class="text-muted">Laki-laki</small>
                    </div>

                    <div>
                        <div class="gender-number text-danger">
                            {{ number_format($totalPerempuan) }}
                        </div>
                        <small class="text-muted">Perempuan</small>
                    </div>
                </div>

                <canvas id="genderChart" height="200"></canvas>
            </div>
        </div>

    </div>

</div>


{{-- ================= STYLE ================= --}}
<style>

.dashboard-wrapper {
    padding: 30px 20px;
    background: #f8fafc;
    min-height: 100vh;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.filter-container {
    background: white;
    padding: 10px 18px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
}

.filter-label {
    font-size: 13px;
    color: #6b7280;
}

.filter-select {
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    min-width: 100px;
}

.stat-card {
    background: white;
    border-radius: 18px;
    padding: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.04);
    transition: 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
}

.stat-title {
    font-size: 13px;
    color: #6b7280;
}

.stat-value {
    font-size: 26px;
    font-weight: 700;
    margin-top: 4px;
}

.stat-icon {
    font-size: 26px;
    color: #9ca3af;
}

.dashboard-card {
    background: white;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.05);
}

.gender-summary {
    display: flex;
    justify-content: space-around;
}

.gender-number {
    font-size: 22px;
    font-weight: 700;
}

</style>


{{-- ================= CHART JS ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const data = {
    bulanLabels: @json($bulanLabels ?? []),
    pesertaBulanan: @json($pesertaBulanan ?? []),
    kunjunganBulanan: @json($kunjunganBulanan ?? []),
    genderLabels: @json($genderLabels ?? []),
    genderData: @json($genderData ?? [])
};

// LINE CHART (Peserta + Kunjungan)
new Chart(document.getElementById('statistikChart'), {
    type: 'line',
    data: {
        labels: data.bulanLabels,
        datasets: [
            {
                label: 'Peserta',
                data: data.pesertaBulanan,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.08)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            },
            {
                label: 'Kunjungan',
                data: data.kunjjunganBulanan ?? data.kunjunganBulanan,
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22,163,74,0.08)',
                borderWidth: 2,
                tension: 0.4,
                borderDash: [6, 6],
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false
        },
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

// DOUGHNUT GENDER
new Chart(document.getElementById('genderChart'), {
    type: 'doughnut',
    data: {
        labels: data.genderLabels,
        datasets: [{
            data: data.genderData,
            backgroundColor: ['#3b82f6', '#ef4444']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>

@endsection
