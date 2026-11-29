   <div class="col-lg-3 col-md-6 col-sm-12">
       <div class="small-box bg-cyan text-white shadow-sm dashboard-box">
           <div class="inner">
               <h3>{{ $totalPayment }} Tk</h3>
               <p>BDT Payment</p>
           </div>
           <div class="icon">
               <i class="fas fa-credit-card"></i>
           </div>
           <a href="{{ route('payments.index') }}" class="small-box-footer">
               More Info <i class="fas fa-arrow-circle-right"></i>
           </a>
       </div>
   </div>

   {{-- Dollar Payment --}}
   <div class="col-lg-3 col-md-6 col-sm-12">
       <div class="small-box bg-cyan text-white shadow-sm dashboard-box">
           <div class="inner">
               <h3>$ {{ $totalPaymentInDollar }}</h3>
               <p>Dollar Payment</p>
           </div>
           <div class="icon">
               <i class="fas fa-credit-card"></i>
           </div>
           <a href="{{ route('payments.index') }}" class="small-box-footer">
               More Info <i class="fas fa-arrow-circle-right"></i>
           </a>
       </div>
   </div>
