<div class="col-lg-3 col-md-6 col-sm-12">
    <div class="small-box bg-success text-white shadow-sm dashboard-box">
        <div class="inner">
            <h3>{{ $salesAmount }} Tk</h3>
            <p>Sales Amount</p>
        </div>
        <div class="icon">
            <i class="fas fa-cash-register"></i>
        </div>
    </div>
</div>

{{-- Receive --}}
<div class="col-lg-3 col-md-6 col-sm-12">
    <div class="small-box bg-indigo text-white shadow-sm dashboard-box">
        <div class="inner">
            <h3>{{ $receiveAmount }} Tk</h3>
            <p>Receive Amount</p>
        </div>
        <div class="icon">
            <i class="fas fa-hand-holding-usd"></i>
        </div>
    </div>
</div>

{{-- Due --}}
<div class="col-lg-3 col-md-6 col-sm-12">
    <div class="small-box bg-danger text-white shadow-sm dashboard-box">
        <div class="inner">
            <h3>{{ $dueAmount }} Tk</h3>
            <p>Due Amount</p>
        </div>
        <div class="icon">
            <i class="fas fa-hourglass-end"></i>
        </div>
    </div>
</div>

{{-- Payments --}}
<div class="col-lg-3 col-md-6 col-sm-12">
    <div class="small-box bg-cyan text-white shadow-sm dashboard-box">
        <div class="inner">
            <h3>{{ $totalPayment }} Tk</h3>
            <p>Total Payment</p>
        </div>
        <div class="icon">
            <i class="fas fa-credit-card"></i>
        </div>
    </div>
</div>
