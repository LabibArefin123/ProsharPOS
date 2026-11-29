 <div class="col-lg-3 col-md-6 col-sm-12">
     <div class="small-box bg-info text-white shadow-sm dashboard-box">
         <div class="inner">
             <h3>{{ $total_products ?? 0 }}</h3>
             <p>Total Products</p>
         </div>
         <div class="icon">
             <i class="fas fa-box"></i>
         </div>
     </div>
 </div>

 <div class="col-lg-3 col-md-6 col-sm-12">
     <div class="small-box bg-warning text-white shadow-sm dashboard-box">
         <div class="inner">
             <h3>{{ $total_stock_movements ?? 0 }}</h3>
             <p>Stock Movement</p>
         </div>
         <div class="icon">
             <i class="fas fa-random"></i>
         </div>
     </div>
 </div>

 <div class="col-lg-3 col-md-6 col-sm-12">
     <div class="small-box bg-danger text-white shadow-sm dashboard-box">
         <div class="inner">
             <h3>{{ $damaged_products ?? 0 }}</h3>
             <p>Damaged Products</p>
         </div>
         <div class="icon">
             <i class="fas fa-exclamation-triangle"></i>
         </div>
     </div>
 </div>

 <div class="col-lg-3 col-md-6 col-sm-12">
     <div class="small-box bg-secondary text-white shadow-sm dashboard-box">
         <div class="inner">
             <h3>{{ $expired_products ?? 0 }}</h3>
             <p>Expired Products</p>
         </div>
         <div class="icon">
             <i class="fas fa-clock"></i>
         </div>
     </div>
 </div>
